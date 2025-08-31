<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Profile\UpdatePasswordRequest;
use App\Http\Requests\Admin\Profile\UpdateProfileRequest;
use App\Services\AdminService;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Admin Profile Controller
 *
 * Handles all profile-related operations for administrators including
 * viewing, editing, and updating profile information and passwords.
 *
 * @package App\Http\Controllers\Admin
 * @author Your Name
 * @since 1.0.0
 */
class ProfileController extends Controller
{
    /**
     * @var AdminService $adminService
     */
    private AdminService $adminService;

    /**
     * Constructor
     *
     * Initializes the ProfileController with required dependencies.
     *
     * @param AdminService $adminService Service for admin operations
     */
    public function __construct(AdminService $adminService)
    {
        $this->adminService = $adminService;
    }

    /**
     * Show the admin profile page
     *
     * Displays the main profile view with all admin information
     * including personal details, account statistics, and verification status.
     *
     * @return View The profile show view with admin data
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If admin not found
     */
    public function show(): View
    {
        $adminId = Auth::guard('admin')->id();
        $admin = $this->adminService->getAdminWithStats($adminId);

        return view('admin.profile.show', compact('admin'));
    }

    /**
     * Show the profile edit form
     *
     * Displays the form for editing admin profile information
     * such as name and email address.
     *
     * @return View The profile edit form view with current admin data
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If admin not found
     */
    public function edit(): View
    {
        $adminId = Auth::guard('admin')->id();
        $admin = $this->adminService->getAdminById($adminId);

        return view('admin.profile.edit', compact('admin'));
    }

    /**
     * Update the admin profile information
     *
     * Processes the profile update request and updates the admin's
     * name and email address in the database.
     *
     * @param UpdateProfileRequest $request Validated profile update request
     * @return RedirectResponse Redirect to profile show page with success message
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If admin not found
     * @throws Exception If update operation fails
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $adminId = Auth::guard('admin')->id();

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        $updatedAdmin = $this->adminService->updateProfile($adminId, $updateData);

        if ( ! $updatedAdmin) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Failed to update profile. Please try again.']);
        }

        return redirect()->route('admin.profile.show')
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Show the password change form
     *
     * Displays the form for changing the admin's password
     * with current password verification.
     *
     * @return View The password change form view
     */
    public function changePassword(): View
    {
        return view('admin.profile.change-password');
    }

    /**
     * Update the admin password
     *
     * Processes the password change request, verifies the current password,
     * and updates to the new password if validation passes.
     *
     * @param UpdatePasswordRequest $request Validated password update request
     * @return RedirectResponse Redirect to profile show page with success message
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException If admin not found
     * @throws Exception If password update operation fails
     */
    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $adminId = Auth::guard('admin')->id();

        // Verify current password using service
        if ( ! $this->adminService->verifyCurrentPassword($adminId, $request->current_password)) {
            return redirect()->back()
                ->withInput($request->only('current_password'))
                ->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        // Update password using service
        $updatedAdmin = $this->adminService->updatePassword($adminId, $request->password);

        if ( ! $updatedAdmin) {
            return redirect()->back()
                ->withInput($request->only('current_password'))
                ->withErrors(['error' => 'Failed to update password. Please try again.']);
        }

        return redirect()->route('admin.profile.show')
            ->with('success', 'Password changed successfully!');
    }
}
