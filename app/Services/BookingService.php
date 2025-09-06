<?php

namespace App\Services;

use App\Enums\Booking\StatusEnum;
use App\Models\Booking;
use App\Repositories\BookingRepository;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BookingService extends BaseService
{
    /**
     * @var NotificationService $notificationService
     */
    private NotificationService $notificationService;

    /**
     * Constructor
     *
     * @param BookingRepository $baseRepository
     * @param NotificationService $notificationService
     * @return void
     */
    public function __construct(BookingRepository $baseRepository, NotificationService $notificationService)
    {
        parent::__construct($baseRepository);
        $this->notificationService = $notificationService;
    }

    public function createBooking(array $data, int $userId): ?Model
    {
        $data['user_id'] = $userId;
        $data['status'] = StatusEnum::PENDING;
        $attachments = null;
        if (isset($data['attachments'])) {
            $attachments = $data['attachments'];
            unset($data['attachments']);
        }
        $booking = $this->create($data);

        if ( ! empty($attachments) && is_array($attachments) && count($attachments)) {
            foreach ($attachments as $attachment) {
                $directory = Booking::STORAGE_DIRECTORY . '/' . $booking->booking_id;
                $attachmentsList[] = Storage::disk('public')->put($directory, $attachment);
            }
            $booking = $this->update($booking->id, ['attachments' => $attachmentsList]);
        }

        // Notify the freelancer
        $this->notificationService->createUserNotification(
            'New Booking Request',
            $booking->user->name . ' has requested for a new booking',
            $data['freelancer_id'],
        );

        return $booking;
    }

    /**
     * @throws Exception
     */
    public function deleteAttachment(int $bookingId, int $userId, string $attachmentName): void
    {
        // Find the booking
        $booking = $this->findOrFail($bookingId);

        if ($booking->user_id !== $userId) {
            throw new Exception('You are not allowed to perform this action');
        }

        // Check if the file exists and delete it
        if (Storage::disk('public')->exists($attachmentName)) {
            Storage::disk('public')->delete($attachmentName);
        }
    }

    /**
     * Update Booking
     *
     * @throws Exception
     */
    public function updateBooking(int $userId, array $data): ?Model
    {
        try {
            DB::beginTransaction();
            $booking = $this->findOrFail($data['booking_id']);

            if (StatusEnum::PENDING === $booking->status || StatusEnum::CONFIRMED === $booking->status) {
                if ($booking->user_id === $userId) {
                    // User can only Cancel the appointment or update Attachments or Description
                    if (isset($data['status']) && $data['status'] !== StatusEnum::CANCELLED->value) {
                        throw new Exception('You are not allowed to update the booking status.');
                    }

                    // Handle Attachments
                    if ( ! empty($data['attachments']) && is_array($data['attachments'])) {
                        $attachmentsList = [];

                        foreach ($data['attachments'] as $attachment) {
                            $directory = Booking::STORAGE_DIRECTORY . '/' . $booking->booking_id;
                            $attachmentsList[] = Storage::disk('public')->put($directory, $attachment);
                        }

                        // Ensure existing attachments are an array
                        $existingAttachments = $booking->attachments ?? [];
                        if ( ! is_array($existingAttachments)) {
                            $existingAttachments = [];
                        }

                        // Merge new and existing attachments
                        $data['attachments'] = array_merge($existingAttachments, $attachmentsList);
                    }

                    // Update the booking
                    $booking = $this->update($booking->id, $data);
                } elseif ($booking->freelancer_id === $userId) {
                    // Freelancer can only Accept or Reject a pending appointment
                    if (isset($data['status'])) {
                        //                        if ( ! in_array($data['status'], [StatusEnum::REJECTED->value], true)) {
                        //                            throw new Exception('Freelancer! You are not allowed to update the booking status.');
                        //                        }
                        $booking = $this->update($booking->id, ['status' => $data['status']]);
                    }
                }
            } else {
                throw new Exception('Booking cannot be updated.', 400);
            }

            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }

        $title = 'Booking Updated';
        $description = 'Booking ' . $booking->booking_id . ' has been updated. Check your bookings for further details';
        $this->notificationService->createUserNotification(
            $title,
            $description,
            $booking->freelancer_id,
        );
        $this->notificationService->createUserNotification(
            $title,
            $description,
            $userId,
        );

        return $booking;
    }

    /**
     * Get count of active bookings for a user
     *
     * @param int $userId
     * @return int
     */
    public function getActiveBookingsCount(int $userId): int
    {
        return $this->allWhere([
            ['freelancer_id', '=', $userId],
            ['user_id', '=', $userId],
            ['status', 'in', [StatusEnum::PENDING->value, StatusEnum::CONFIRMED->value]],
        ])->count();
    }
}
