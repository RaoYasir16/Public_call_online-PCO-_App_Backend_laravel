<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', fn () => redirect()->route('admin.login'));


Route::middleware('guest:admin')->group(function (): void {
    Route::get('login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [App\Http\Controllers\Admin\Auth\LoginController::class, 'login']);
    Route::get('password/reset', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [App\Http\Controllers\Admin\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [App\Http\Controllers\Admin\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [App\Http\Controllers\Admin\Auth\ResetPasswordController::class, 'reset'])->name('password.update');
    Route::get('password/confirm', [App\Http\Controllers\Admin\Auth\ConfirmPasswordController::class, 'showConfirmForm'])->name('password.confirm');
    Route::post('password/confirm', [App\Http\Controllers\Admin\Auth\ConfirmPasswordController::class, 'confirm']);
    Route::get('email/verify', [App\Http\Controllers\Admin\Auth\VerificationController::class, 'show'])->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', [App\Http\Controllers\Admin\Auth\VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('email/resend', [App\Http\Controllers\Admin\Auth\VerificationController::class, 'resend'])->name('verification.resend');
});
Route::middleware('auth:admin')->group(function (): void {
    // Logout
    Route::post('logout', [App\Http\Controllers\Admin\Auth\LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/change-password', [App\Http\Controllers\Admin\ProfileController::class, 'changePassword'])->name('profile.change-password');
    Route::put('/profile/change-password', [App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.update-password');

    // Admin Notifications
    Route::prefix('notifications')->name('notifications.')->group(function (): void {
        Route::get('/', [App\Http\Controllers\Admin\AdminNotificationController::class, 'index'])->name('index');
        Route::get('/unread-count', [App\Http\Controllers\Admin\AdminNotificationController::class, 'getUnreadCount'])->name('unread-count');
        Route::get('/recent', [App\Http\Controllers\Admin\AdminNotificationController::class, 'getRecentNotifications'])->name('recent');
        Route::post('/{id}/mark-read', [App\Http\Controllers\Admin\AdminNotificationController::class, 'markAsRead'])->name('mark-read');
        Route::post('/mark-all-read', [App\Http\Controllers\Admin\AdminNotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::post('/{id}/delete', [App\Http\Controllers\Admin\AdminNotificationController::class, 'delete'])->name('delete');
    });

    // Users
    Route::resource('/customers', App\Http\Controllers\Admin\CustomerController::class);

    // Freelancers
    Route::resource('/freelancer-categories', App\Http\Controllers\Admin\FreelancerCategoryController::class);
    Route::resource('/freelancers', App\Http\Controllers\Admin\FreelancerController::class);
    Route::resource('/freelancer-requests', App\Http\Controllers\Admin\FreelancerRequestController::class);
    Route::resource('/freelancer-update-requests', App\Http\Controllers\Admin\FreelancerUpdateRequestController::class);


    Route::prefix('system-setting')->name('system-settings.')->group(function (): void {
        Route::get('/business', [App\Http\Controllers\Admin\SystemSetting\BusinessSettingController::class, 'index'])->name('business');
        Route::post('/business', [App\Http\Controllers\Admin\SystemSetting\BusinessSettingController::class, 'update']);
        Route::get('/content', [App\Http\Controllers\Admin\SystemSetting\ContentSettingController::class, 'index'])->name('content');
        Route::post('/content', [App\Http\Controllers\Admin\SystemSetting\ContentSettingController::class, 'update']);
        Route::get('/apps', [App\Http\Controllers\Admin\SystemSetting\AppSettingController::class, 'index'])->name('apps');
        Route::post('/apps', [App\Http\Controllers\Admin\SystemSetting\AppSettingController::class, 'update']);
        Route::get('/social-login', [App\Http\Controllers\Admin\SystemSetting\SocialLoginSettingController::class, 'index'])->name('social-login');
        Route::post('/social-login', [App\Http\Controllers\Admin\SystemSetting\SocialLoginSettingController::class, 'update']);
        Route::get('/others', [App\Http\Controllers\Admin\SystemSetting\OtherSettingController::class, 'index'])->name('others');
        Route::post('/others', [App\Http\Controllers\Admin\SystemSetting\OtherSettingController::class, 'update']);
        Route::get('/notifications', [App\Http\Controllers\Admin\SystemSetting\NotificationSettingController::class, 'index'])->name('notifications');
        Route::post('/notifications', [App\Http\Controllers\Admin\SystemSetting\NotificationSettingController::class, 'update']);
        Route::post('/test-firebase', [App\Http\Controllers\Admin\SystemSetting\NotificationSettingController::class, 'testFirebase'])->name('test-firebase');
    });


    // User Activity
    Route::get('/activities', [App\Http\Controllers\Admin\UserActivityController::class, '__invoke'])->name('activities');
    Route::get('/activities/{id}', [App\Http\Controllers\Admin\UserActivityController::class, 'show'])->name('activities.show');

    Route::get("test", function (): void {
        $user = App\Models\User::query()->find(8);
        dump(
            Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_picture),
            Illuminate\Support\Facades\Storage::disk('public')->url($user->profile_picture),
        );
        echo "<img src='" . Illuminate\Support\Facades\Storage::disk('public')->url($user->profile_picture) . "' />";
        dd($user, $user->profile_picture, $user->profile_picture_url);
    });
});
