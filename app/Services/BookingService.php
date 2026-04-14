<?php

namespace App\Services;

use App\Enums\Booking\StatusEnum;
use App\Models\Booking;
use App\Repositories\BookingRepository;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Log;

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

        if (! empty($attachments) && is_array($attachments) && count($attachments)) {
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
    // public function updateBooking(int $userId, array $data): ?Model
    // {
    //     try {
    //         Log::info('Entered in try conditions');
    //         DB::beginTransaction();
    //         $booking = $this->findOrFail($data['booking_id']);
    //         Log::info('Entered in transcation conditions');
    //         if (StatusEnum::PENDING === $booking->status || StatusEnum::CONFIRMED === $booking->status) {
    //             Log::info('Entered in first if conditions');
    //             if ($booking->user_id === $userId) {
    //                 Log::info('Entered in if conditions');
    //                 // User can only Cancel the appointment or update Attachments or Description
    //                 if (isset($data['status']) && $data['status'] !== StatusEnum::CANCELLED->value) {
    //                     throw new Exception('You are not allowed to update the booking status.');
    //                 }

    //                 // Handle Attachments
    //                 if (! empty($data['attachments']) && is_array($data['attachments'])) {
    //                     $attachmentsList = [];

    //                     foreach ($data['attachments'] as $attachment) {
    //                         $directory = Booking::STORAGE_DIRECTORY . '/' . $booking->booking_id;
    //                         $attachmentsList[] = Storage::disk('public')->put($directory, $attachment);
    //                     }

    //                     // Ensure existing attachments are an array
    //                     $existingAttachments = $booking->attachments ?? [];
    //                     if (! is_array($existingAttachments)) {
    //                         $existingAttachments = [];
    //                     }

    //                     // Merge new and existing attachments
    //                     $data['attachments'] = array_merge($existingAttachments, $attachmentsList);
    //                 }

    //                 // Update the booking
    //                 //$booking = $this->update($booking->id, $data);
    //                 $booking->fill($data);

    //                 // Save updated record
    //                 $booking->save();
    //             } elseif ($booking->freelancer_id === $userId) {
    //                 Log::info('Entered in else conditions');
    //                 // Freelancer can only Accept or Reject a pending appointment
    //                 if (isset($data['status'])) {
    //                     if (! in_array($data['status'], [StatusEnum::REJECTED->value], true)) {
    //                         throw new Exception('Freelancer! You are not allowed to update the booking status.');
    //                     }

    //                     $booking = Booking::find($booking->id);
    //                     //$booking->update(['status' => $data['status'],]);
    //                     $booking->fill($data);

    //                     // Save updated record
    //                     $booking->save();
    //                     Log::info('Booking status updated by freelancer', ['booking_id' => $booking->id, 'new_status' => $data['status']]);
    //                 }
    //             }
    //         } else {
    //             throw new Exception('Booking cannot be updated.', 400);
    //         }
    //         DB::commit();
    //     } catch (Exception $exception) {
    //         DB::rollBack();
    //         throw $exception;
    //     }

    //     $title = 'Booking Updated ' . $data['status'];
    //     $description = 'Booking ' . $booking->booking_id . ' has been updated. Check your bookings for further details';
    //     $this->notificationService->createUserNotification(
    //         $title,
    //         $description,
    //         $booking->freelancer_id,
    //     );
    //     $this->notificationService->createUserNotification(
    //         $title,
    //         $description,
    //         $userId,
    //     );

    //     return $booking;
    // }
    public function updateBooking(int $userId, array $data): ?Model
    {
        try {
            $booking = $this->findOrFail($data['booking_id']);

            Log::info('Updating booking', [
                'booking_id' => $booking->id,
                'current_status' => $booking->status,
                'incoming_data' => $data,
                'user_id' => $userId,
                'booking_user_id' => $booking->user_id,
                'booking_freelancer_id' => $booking->freelancer_id,
            ]);

            // ✅ Handle attachments (merge new + old)
            if (!empty($data['attachments']) && is_array($data['attachments'])) {
                $attachmentsList = [];
                foreach ($data['attachments'] as $attachment) {
                    $directory = Booking::STORAGE_DIRECTORY . '/' . $booking->booking_id;
                    $attachmentsList[] = Storage::disk('public')->put($directory, $attachment);
                }

                $existingAttachments = is_array($booking->attachments) ? $booking->attachments : [];
                $data['attachments'] = array_merge($existingAttachments, $attachmentsList);
            }

            // ✅ Only allow valid statuses (optional safeguard)
            if (isset($data['status']) && !in_array($data['status'], [
                StatusEnum::PENDING->value,
                StatusEnum::CONFIRMED->value,
                StatusEnum::CANCELLED->value,
                StatusEnum::REJECTED->value,
                StatusEnum::COMPLETED->value,
            ], true)) {
                throw new Exception('Invalid booking status value.');
            }

            // ✅ Update booking (any field)
            $booking->fill($data)->save();

            Log::info('Booking updated successfully', [
                'booking_id' => $booking->id,
                'updated_by_user_id' => $userId,
                'new_values' => $data
            ]);

            // ✅ Create notifications for both parties
            $title = 'Booking Updated: ' . ($data['status'] ?? $booking->status);
            $description = 'Booking ' . $booking->booking_id . ' has been updated successfully.';

            $this->notificationService->createUserNotification($title, $description, $booking->freelancer_id);
            $this->notificationService->createUserNotification($title, $description, $booking->user_id);
            $title = 'Booking Updated ' . $data['status'];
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


            return $booking->fresh(); // return updated data

        } catch (Exception $exception) {
            Log::error('Booking update failed', ['error' => $exception->getMessage()]);
            throw $exception;
        }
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
