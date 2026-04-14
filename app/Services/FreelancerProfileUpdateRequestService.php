<?php

namespace App\Services;

use App\Enums\Freelancer\RequestStatusEnum;
use App\Models\FreelancerProfileUpdateRequest;
use App\Models\User;
use App\Repositories\FreelancerProfileUpdateRequestRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FreelancerProfileUpdateRequestService extends BaseService
{
    /**
     * @var NotificationService $notificationService
     */
    private NotificationService $notificationService;

    /**
     * Constructor
     */
    public function __construct(
        FreelancerProfileUpdateRequestRepository $baseRepository,
        NotificationService $notificationService
    ) {
        parent::__construct($baseRepository);
        $this->notificationService = $notificationService;
    }

    /**
     * Create New Profile Update Request or update the pending one
     *
     * @throws Exception
     */
    public function updateOrCreateProfileUpdateRequest(User $user, array $data): void
    {
        $exitingPendingRequest = $this->firstWhere([
            ['user_id', '=', $user->id],
            ['status', '=', RequestStatusEnum::PENDING->value],
        ]);

        if ( ! empty($data['image'])) {
            // TODO::Remove old image
            $data['profile_picture'] = Storage::disk('public')->put(FreelancerProfileUpdateRequest::PROFILE_PICTURE_STORAGE_DIRECTORY, $data['image']);
            unset($data['image']);
        } else {
            unset($data['profile_picture'], $data['image']);
        }

        if ($exitingPendingRequest) {
            // Validate $data
            $validData = array_filter($data, function ($value) {
                return null !== $value && '' !== $value; // Filter out null and empty string values
            });

            if ( ! count($validData)) {
                throw new Exception('Invalid Data provided', 422);
            }
            $oldImagePath = $exitingPendingRequest->data['profile_picture'] ?? '';
            $mergedData = array_replace($exitingPendingRequest->data, $validData);
            $this->update($exitingPendingRequest->id, ['data' => $mergedData]);
            if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                Storage::disk('public')->delete($oldImagePath);
            }
        } else {
            $profileUpdateRequest = $this->create([
                'user_id' => $user->id,
                'status' => RequestStatusEnum::PENDING,
                'data' => $data,
            ]);

            // Generate admin notification
            $this->notificationService->createAdminNotification(
                'Profile Update Request',
                "Freelancer {$user->name} ({$user->freelancer_id}) has requested a profile update."
            );
        }
    }

    /**
     * @throws Exception
     */
    public function adminUpdateRequest(string $requestId, array $data): void
    {
        $updateRequest = $this->findOrFail($requestId);
        $oldImagePath = '';
        try {
            DB::beginTransaction();
            if (RequestStatusEnum::APPROVED === $updateRequest->status) {
                throw new Exception('Request already approved', 422);
            }

            if (RequestStatusEnum::APPROVED->value === $data['status']) {
                $dataToUpdate = $updateRequest->data;
                $user = $updateRequest->user();
                $oldImagePath = '';
                $userPayload = [];

                $freelancerDetailsPayload = [];

                // Freelancer General Data
                if (isset($dataToUpdate['name'])) {
                    $userPayload['name'] = $dataToUpdate['name'];
                }
                if (isset($dataToUpdate['email'])) {
                    $userPayload['email'] = $dataToUpdate['email'];
                }
                if (isset($dataToUpdate['phone'])) {
                    $userPayload['phone'] = $dataToUpdate['phone'];
                }
                if (isset($dataToUpdate['image'])) {
                    // Get the old image path before updating
                    $oldImagePath = $user->profile_picture;

                    // Store the new image
                    $newImagePath = Storage::disk('public')->putFile(
                        User::PROFILE_PICTURE_STORAGE_DIRECTORY,
                        $dataToUpdate['profile_picture']
                    );

                    // Update user payload with new path
                    $userPayload['profile_picture'] = $newImagePath;
                }
                if (isset($dataToUpdate['country_id'])) {
                    $userPayload['country_id'] = $dataToUpdate['country_id'];
                }
                if (isset($dataToUpdate['city_id'])) {
                    $userPayload['city_id'] = $dataToUpdate['city_id'];
                }

                // freelancer details data
                if (isset($dataToUpdate['about'])) {
                    $freelancerDetailsPayload['about'] = $dataToUpdate['about'];
                }
                if (isset($dataToUpdate['category_id'])) {
                    $freelancerDetailsPayload['category_id'] = $dataToUpdate['category_id'];
                }
                if (isset($dataToUpdate['whatsapp_number'])) {
                    $freelancerDetailsPayload['whatsapp_number'] = $dataToUpdate['whatsapp_number'];
                }

                if ( ! empty($userPayload)) {
                    $user->update($userPayload);
                }
                if ( ! empty($freelancerDetailsPayload)) {
                    $user->freelancerDetail()->update($freelancerDetailsPayload);
                }
            }
            $this->update($updateRequest->id, $data);

            // Delete old image after successful upload
            if ($oldImagePath && Storage::disk('public')->exists($oldImagePath)) {
                Storage::disk('public')->delete($oldImagePath);
            }

            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            throw $exception;
        }
    }

    /**
     * Clean up user profile update requests for account deletion
     *
     * @param int $userId
     * @return void
     */
    public function cleanupUserRequests(int $userId): void
    {
        $this->updateWhere([['user_id', '=', $userId]], [
            'data' => [
                'name' => 'Deleted Profile Update Request',
                'email' => 'Deleted Profile Update Request',
                'phone' => 'Deleted Profile Update Request',
                'image' => 'Deleted Profile Update Request',
            ],
        ]);
    }
}
