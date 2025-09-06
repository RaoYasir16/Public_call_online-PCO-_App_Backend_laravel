<?php

namespace App\Services;

use App\Enums\User\UserStatus;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Class DeleteAccountService
 *
 * Handles user account deletion with data anonymization while preserving
 * statistical data and reports integrity.
 *
 * @package App\Services
 */
class DeleteAccountService extends BaseService
{
    private BookingService $bookingService;
    private FreelancerPortfolioService $portfolioService;
    private FreelancerProfileUpdateRequestService $profileUpdateService;

    public function __construct(
        BookingService $bookingService,
        FreelancerPortfolioService $portfolioService,
        FreelancerProfileUpdateRequestService $profileUpdateService
    ) {
        $this->bookingService = $bookingService;
        $this->portfolioService = $portfolioService;
        $this->profileUpdateService = $profileUpdateService;
    }
    /**
     * Delete user account with data anonymization
     *
     * @param User $user The user to delete
     * @param string $reason Optional reason for deletion
     * @return array Result of the deletion process
     * @throws Exception
     */
    public function deleteUserAccount(User $user): array
    {
        try {
            DB::beginTransaction();

            // Log the deletion attempt
            Log::info('Starting account deletion process', [
                'user_id' => $user->id,
                'email' => $user->email,
            ]);

            // Step 1: Update user status for deletion
            $this->updateUserForDeletion($user);
            // Step 3: Handle file cleanup
            $this->cleanupUserFiles($user);
            // Step 2: Clean up related data while preserving stats
            $this->cleanupRelatedData($user);



            // Step 4: Soft delete the user
            $user->delete();

            // Step 5: Log the successful deletion
            Log::info('Account deletion completed successfully', [
                'user_id' => $user->id,
                'deleted_at' => now()
            ]);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Account deleted successfully',
                'user_id' => $user->id,
                'deleted_at' => now()
            ];
        } catch (Exception $e) {
            DB::rollBack();

            throw new Exception('Failed to delete account: ' . $e->getMessage());
        }
    }


    /**
     * Check if user can be deleted (no active bookings, etc.)
     *
     * @param User $user
     * @return array
     */
    public function canDeleteUser(User $user): array
    {
        $activeBookings = $this->bookingService->getActiveBookingsCount($user->id);

        $canDelete = 0 === $activeBookings;

        return [
            'can_delete' => $canDelete,
            'active_bookings' => $activeBookings,
            'reason' => $canDelete ? 'User can be deleted' : 'You have active bookings that must be completed first before deleting your account'
        ];
    }

    /**
     * Update user status for deletion
     *
     * @param User $user
     * @return void
     */
    private function updateUserForDeletion(User $user): void
    {
        $deletedAt = now();

        // Update user status and add deletion reason
        $user->update([
            'status' => UserStatus::INACTIVE,
            'deleted_at' => $deletedAt,
            'email' => 'deleted_' . $user->id . '_' . time() . '@deleted.local',
            'phone' => 'deleted_' . str_pad(rand(1000000, 9999999), 7, '0', STR_PAD_LEFT),
        ]);
    }

    /**
     * Clean up related data while preserving statistical integrity
     *
     * @param User $user
     * @return void
     */
    private function cleanupRelatedData(User $user): void
    {
        // Clean up freelancer details (keep for stats but mark as inactive)
        if ($user->freelancerDetail) {
            $user->freelancerDetail?->update([
                'bio' => 'This profile has been deleted',
                'skills' => null,
                'hourly_rate' => null,
                'availability' => null,
            ]);
        }

        // Clean up portfolio items using service
        $this->portfolioService->cleanupUserPortfolio($user->id);

        // Clean up profile update requests using service
        $this->profileUpdateService->cleanupUserRequests($user->id);

        Log::info('Related data cleaned up', [
            'user_id' => $user->id,
            'freelancer_detail_updated' => $user->freelancerDetail ? true : false,
        ]);
    }

    /**
     * Clean up user files
     *
     * @param User $user
     * @return void
     */
    private function cleanupUserFiles(User $user): void
    {
        try {
            // Delete profile picture
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            // Delete portfolio images using service
            $this->portfolioService->cleanupUserFiles($user->id);

            Log::info('User files cleaned up', [
                'user_id' => $user->id,
                'profile_picture_deleted' => $user->profile_picture ? true : false,
            ]);
        } catch (Exception $e) {
            Log::warning('File cleanup failed for user', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            // Don't throw exception for file cleanup failures
        }
    }
}
