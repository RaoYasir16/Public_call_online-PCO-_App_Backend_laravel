<?php

namespace App\Services;

use App\Repositories\AdminRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class AdminService extends BaseService
{
    /**
     * @var AdminRepository $adminRepository
     */
    private AdminRepository $adminRepository;

    /**
     * Constructor
     *
     * @param AdminRepository $baseRepository
     */
    public function __construct(AdminRepository $baseRepository)
    {
        parent::__construct($baseRepository);
        $this->adminRepository = $baseRepository;
    }

    /**
     * Get admin by ID with optional relations
     *
     * @param int $id Admin ID
     * @param array $relations Relations to load
     * @return Model|null Admin model or null if not found
     */
    public function getAdminById(int $id, array $relations = []): ?Model
    {
        return $this->adminRepository->findOrFail($id, $relations);
    }

    /**
     * Get admin by email
     *
     * @param string $email Admin email address
     * @param array $relations Relations to load
     * @return Model|null Admin model or null if not found
     */
    public function getAdminByEmail(string $email, array $relations = []): ?Model
    {
        return $this->adminRepository->firstWhere([['email', '=', $email]], $relations);
    }

    /**
     * Update admin profile information
     *
     * @param int $id Admin ID
     * @param array $data Profile data to update
     * @return Model|null Updated admin model or null if update fails
     */
    public function updateProfile(int $id, array $data): ?Model
    {
        return $this->adminRepository->update($id, $data);
    }

    /**
     * Update admin password
     *
     * @param int $id Admin ID
     * @param string $newPassword New password (will be hashed)
     * @return Model|null Updated admin model or null if update fails
     */
    public function updatePassword(int $id, string $newPassword): ?Model
    {
        $hashedPassword = Hash::make($newPassword);
        return $this->adminRepository->update($id, ['password' => $hashedPassword]);
    }

    /**
     * Verify current password for admin
     *
     * @param int $id Admin ID
     * @param string $currentPassword Current password to verify
     * @return bool True if password matches, false otherwise
     */
    public function verifyCurrentPassword(int $id, string $currentPassword): bool
    {
        $admin = $this->adminRepository->findOrFail($id);
        return Hash::check($currentPassword, $admin->password);
    }

    /**
     * Get admin with profile statistics
     *
     * @param int $id Admin ID
     * @return Model|null Admin model with calculated statistics
     */
    public function getAdminWithStats(int $id): ?Model
    {
        $admin = $this->adminRepository->findOrFail($id);

        // Add calculated statistics to the admin model
        $admin->days_active = $admin->created_at->diffInDays(now());
        $admin->days_since_update = $admin->updated_at->diffInDays($admin->created_at);

        return $admin;
    }
}
