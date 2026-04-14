<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\Auth\ConfirmPasswordController;
use App\Http\Controllers\Admin\Auth\VerificationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\FreelancerCategoryController;
use App\Http\Controllers\Admin\FreelancerController;
use App\Http\Controllers\Admin\FreelancerRequestController;
use App\Http\Controllers\Admin\FreelancerUpdateRequestController;
use App\Http\Controllers\Admin\SystemSetting\BusinessSettingController;
use App\Http\Controllers\Admin\SystemSetting\ContentSettingController;
use App\Http\Controllers\Admin\SystemSetting\AppSettingController;
use App\Http\Controllers\Admin\SystemSetting\SocialLoginSettingController;
use App\Http\Controllers\Admin\SystemSetting\OtherSettingController;
use App\Http\Controllers\Admin\SystemSetting\NotificationSettingController;
use App\Http\Controllers\Admin\UserActivityController;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect()->route('admin.login'));

// -------------------- Guest Routes --------------------
Route::middleware('guest:admin')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    // Password Reset
    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

    // Confirm Password
    Route::get('password/confirm', [ConfirmPasswordController::class, 'showConfirmForm'])->name('password.confirm');
    Route::post('password/confirm', [ConfirmPasswordController::class, 'confirm']);

    // Email Verification
    Route::get('email/verify', [VerificationController::class, 'show'])->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', [VerificationController::class, 'verify'])->name('verification.verify');
    Route::post('email/resend', [VerificationController::class, 'resend'])->name('verification.resend');
});

// -------------------- Authenticated Routes --------------------
Route::middleware('auth:admin')->group(function () {

    // Logout
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::get('/change-password', [ProfileController::class, 'changePassword'])->name('change-password');
        Route::put('/change-password', [ProfileController::class, 'updatePassword'])->name('update-password');
    });

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [AdminNotificationController::class, 'index'])->name('index');
        Route::get('/unread-count', [AdminNotificationController::class, 'getUnreadCount'])->name('unread-count');
        Route::get('/recent', [AdminNotificationController::class, 'getRecentNotifications'])->name('recent');
        Route::post('/{id}/mark-read', [AdminNotificationController::class, 'markAsRead'])->name('mark-read');
        Route::post('/mark-all-read', [AdminNotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::post('/{id}/delete', [AdminNotificationController::class, 'delete'])->name('delete');
    });

    // Banners
    Route::prefix('banners')->name('banners.')->group(function () {
        Route::get('/', [BannerController::class, 'index'])->name('index');
        Route::get('/create', [BannerController::class, 'create'])->name('create');
        Route::post('/store', [BannerController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [BannerController::class, 'edit'])->name('edit');
        Route::patch('/update/{id}', [BannerController::class, 'update'])->name('update');
        Route::post('/update/status/{id}', [BannerController::class, 'updateStatus'])->name('status');
        Route::delete('/delete/{id}', [BannerController::class, 'destroy'])->name('delete');
    });

    // Customers
    Route::resource('/customers', CustomerController::class);

    // Freelancers
    Route::resource('/freelancer-categories', FreelancerCategoryController::class);
    Route::resource('/freelancers', FreelancerController::class);
    Route::resource('/freelancer-requests', FreelancerRequestController::class);
    Route::resource('/freelancer-update-requests', FreelancerUpdateRequestController::class);

    // System Settings
    Route::prefix('system-setting')->name('system-settings.')->group(function () {
        Route::get('/business', [BusinessSettingController::class, 'index'])->name('business');
        Route::post('/business', [BusinessSettingController::class, 'update']);
        Route::get('/content', [ContentSettingController::class, 'index'])->name('content');
        Route::post('/content', [ContentSettingController::class, 'update']);
        Route::get('/apps', [AppSettingController::class, 'index'])->name('apps');
        Route::post('/apps', [AppSettingController::class, 'update']);
        Route::get('/social-login', [SocialLoginSettingController::class, 'index'])->name('social-login');
        Route::post('/social-login', [SocialLoginSettingController::class, 'update']);
        Route::get('/others', [OtherSettingController::class, 'index'])->name('others');
        Route::post('/others', [OtherSettingController::class, 'update']);
        Route::get('/notifications', [NotificationSettingController::class, 'index'])->name('notifications');
        Route::post('/notifications', [NotificationSettingController::class, 'update']);
        Route::post('/test-firebase', [NotificationSettingController::class, 'testFirebase'])->name('test-firebase');
    });

    // User Activity
    Route::get('/activities', UserActivityController::class)->name('activities');
    Route::get('/activities/{id}', [UserActivityController::class, 'show'])->name('activities.show');

    //Test Route
    Route::get('test', function () {
        $user = User::find(8);
        dump(
            Storage::disk('public')->exists($user->profile_picture),
            Storage::disk('public')->url($user->profile_picture)
        );
        echo "<img src='" . Storage::disk('public')->url($user->profile_picture) . "' />";
        dd($user, $user->profile_picture, $user->profile_picture_url);
    });
});