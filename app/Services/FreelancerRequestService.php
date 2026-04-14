<?php

namespace App\Services;

use App\Enums\Freelancer\RequestStatusEnum;
use App\Enums\User\UserTypeEnum;
use App\Events\FreelancerRequestStatusUpdatedEvent;
use App\Models\FreelancerCategory;
use App\Models\FreelancerRequest as ModelsFreelancerRequest;
use App\Repositories\FreelancerRequestRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

        // Handle other_category
        if (!empty($data['other_category'])) {

            $category = \App\Models\FreelancerCategory::create([
                'name' => $data['other_category'],
                'icon' => asset('assets/admin/img/avatars/no-avatar.png'),
            ]);

            // assign new category id
            $data['category_id'] = $category->id;

            // optional: remove other_category
            unset($data['other_category']);
        }

        if (isset($data['cover_picture']) && $data['cover_picture'] instanceof \Illuminate\Http\UploadedFile) {
            // Store in storage/app/public/freelancers/covers
            $path = $data['cover_picture']->store(ModelsFreelancerRequest::STORAGE_DIRECTORY, 'public');

            // Replace uploaded file with path in data array
            $data['cover_picture'] = $path;
        }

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
    // public function adminUpdateRequest(int $requestId, array $data): void
    // {
    //     try {
    //         DB::beginTransaction();
    //         $freelancerRequest = $this->findOrFail($requestId, ['user']);
    //         if ($data['status'] === RequestStatusEnum::APPROVED->value) {

    //             $user = $freelancerRequest->user;

    //             // Make user freelancer
    //             $user->update(['user_type' => UserTypeEnum::FREELANCER]);

    //             // Create or update freelancer details
    //             $user->freelancerDetail()->updateOrCreate(['user_id' => $user->id], [
    //                 'category_id'      => $freelancerRequest->data['category_id'],
    //                 'about'            => $freelancerRequest->data['about'],
    //                 'whatsapp_number'  => $freelancerRequest->data['whatsapp_number'],
    //                 'price'            => $freelancerRequest->data['price'],
    //                 'cover_picture'    => $freelancerRequest->data['cover_picture'],
    //                 'per_side'         => $freelancerRequest->data['per_side'],
    //                 'per_hour'         => $freelancerRequest->data['per_hour'],
    //             ]);

    //             // Notify user
    //             $this->notificationService->createUserNotification(
    //                 'Freelancer Request Approved',
    //                 'Your freelancer request has been approved! You can now start accepting bookings.',
    //                 $user->id
    //             );

    //         } else {

    //             $user = $freelancerRequest->user;

    //             $user->update(['user_type' => UserTypeEnum::CUSTOMER]);

    //             // Delete freelancer details if exist
    //             $user->freelancerDetail()->delete();

    //             // Notification based on status
    //             $statusText = match ($data['status']) {
    //                 RequestStatusEnum::NEEDS_MORE_DATA->value => 'Your freelancer request needs more data. Please update your information.',
    //                 RequestStatusEnum::REJECTED->value => 'Your freelancer request has been rejected.',
    //                 default => 'Your freelancer request status has been updated.',
    //             };

    //             $this->notificationService->createUserNotification(
    //                 'Freelancer Request Updated',
    //                 $statusText,
    //                 $user->id
    //             );
    //         }

    //         // Update Request
    //         $freelancerRequest = $this->update($requestId, $data);
    //         DB::commit();

    //         // Broadcast the status update
    //         broadcast(new FreelancerRequestStatusUpdatedEvent($freelancerRequest));
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         throw $e;
    //     }
    // }


    public function adminUpdateRequest(int $requestId, array $data): void
    {
        try {
            DB::beginTransaction();

            $freelancerRequest = $this->findOrFail($requestId, ['user']);

            if ($data['status'] === RequestStatusEnum::APPROVED->value) {

                $user = $freelancerRequest->user;
                $requestData = $freelancerRequest->data;

                // Determine category id
                if (!empty($requestData['category_id'])) {
                    $categoryId = $requestData['category_id'];
                } else {

                    // Check if category already exists
                    $category = FreelancerCategory::where('name', $requestData['other_category'])->first();

                    if (!$category) {
                        $category = FreelancerCategory::create([
                            'name' => $requestData['other_category'],
                            'icon' => $requestData['category_icon'] ?? asset('assets/admin/img/avatars/no-avatar.png'),
                        ]);
                    }

                    $categoryId = $category->id;
                }

                // Make user freelancer
                $user->update([
                    'user_type' => UserTypeEnum::FREELANCER
                ]);

                // Create or update freelancer details
                $user->freelancerDetail()->updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'category_id'      => $categoryId,
                        'about' => $requestData['about'] ?? 'No description provided',
                        'whatsapp_number'  => $requestData['whatsapp_number'] ?? null,
                        'price'            => $requestData['price'] ?? null,
                        'cover_picture'    => $requestData['cover_picture'] ?? null,
                        'per_side'         => $requestData['per_side'] ?? null,
                        'per_hour'         => $requestData['per_hour'] ?? null,
                    ]
                );

                // Notify user
                $this->notificationService->createUserNotification(
                    'Freelancer Request Approved',
                    'Your freelancer request has been approved! You can now start accepting bookings.',
                    $user->id
                );
            } else {

                $user = $freelancerRequest->user;

                $user->update(['user_type' => UserTypeEnum::CUSTOMER]);

                $user->freelancerDetail()->delete();

                $statusText = match ($data['status']) {
                    RequestStatusEnum::NEEDS_MORE_DATA->value => 'Your freelancer request needs more data. Please update your information.',
                    RequestStatusEnum::REJECTED->value => 'Your freelancer request has been rejected.',
                    default => 'Your freelancer request status has been updated.',
                };

                $this->notificationService->createUserNotification(
                    'Freelancer Request Updated',
                    $statusText,
                    $user->id
                );
            }

            $freelancerRequest = $this->update($requestId, $data);

            DB::commit();

            broadcast(new FreelancerRequestStatusUpdatedEvent($freelancerRequest));
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
