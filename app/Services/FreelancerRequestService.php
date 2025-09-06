<?php

namespace App\Services;

use App\Enums\Freelancer\RequestStatusEnum;
use App\Enums\User\UserTypeEnum;
use App\Events\FreelancerRequestStatusUpdatedEvent;
use App\Repositories\FreelancerRequestRepository;
use Exception;
use Illuminate\Support\Facades\DB;

class FreelancerRequestService extends BaseService
{
    /**
     * @var NotificationService $notificationService
     */
    private NotificationService $notificationService;

    /**
     * Constructor
     *
     * @param FreelancerRequestRepository $baseRepository
     * @param NotificationService $notificationService
     */
    public function __construct(
        FreelancerRequestRepository $baseRepository,
        NotificationService $notificationService
    ) {
        parent::__construct($baseRepository);
        $this->notificationService = $notificationService;
    }

    /**
     * Store Freelancer Request
     *
     * @param array $data
     * @param int $freelancerId
     * @return void
     */
    public function createRequest(array $data, int $freelancerId): void
    {
        $payload = [
            'user_id' => $freelancerId,
            'status' => RequestStatusEnum::PENDING,
            'data' => $data
        ];

        $freelancerRequest = $this->create($payload);

        // Generate admin notification
        $user = \App\Models\User::find($freelancerId);
        if ($user) {
            $this->notificationService->createAdminNotification(
                'New Freelancer Request',
                "User {$user->name} ({$user->freelancer_id}) has submitted a freelancer request."
            );
        }
    }

    /**
     * Update Freelancer Request
     *
     * @throws Exception
     */
    public function adminUpdateRequest(int $requestId, array $data): void
    {
        try {
            DB::beginTransaction();
            $freelancerRequest = $this->findOrFail($requestId, ['user']);
            if (RequestStatusEnum::APPROVED === $freelancerRequest->status) {
                throw new Exception("Can't update already approved request", 422);
            }
            if ($data['status'] === RequestStatusEnum::APPROVED->value) {
                $user = $freelancerRequest->user;
                // Make user freelancer
                $user->update(['user_type' => UserTypeEnum::FREELANCER]);
                $user->freelancerDetail()->updateOrCreate(['user_id' => $user->id], [
                    'category_id' => $freelancerRequest->data['category_id'],
                    'about' => $freelancerRequest->data['about'],
                    'whatsapp_number' => $freelancerRequest->data['whatsapp_number'],
                ]);

                // Create user notification
                $this->notificationService->createUserNotification(
                    'Freelancer Request Approved',
                    'Your freelancer request has been approved! You can now start accepting bookings.',
                    $user->id
                );
            } else {
                // For rejected requests
                $user = $freelancerRequest->user;
                $this->notificationService->createUserNotification(
                    'Freelancer Request Rejected',
                    'Your freelancer request has been rejected. ' . ($data['notes'] ?? 'Please contact support for more information.'),
                    $user->id
                );
            }


            // Update Request
            $freelancerRequest = $this->update($requestId, $data);
            DB::commit();

            // Broadcast the status update
            broadcast(new FreelancerRequestStatusUpdatedEvent($freelancerRequest));
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
