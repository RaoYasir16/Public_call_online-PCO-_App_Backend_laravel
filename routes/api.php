<?php

use Illuminate\Support\Facades\Route;



// prefix freelancer 
Route::get('freelancers/categories/freelancer/rating',[App\Http\Controllers\API\FreelancerController::class,'getFreelancersrating']);
Route::get('freelancers/categories/rating',[App\Http\Controllers\API\FreelancerController::class,'getCategoryByRating']);
Route::get('freelancers/categories/freelancer',[App\Http\Controllers\API\FreelancerController::class,'getFreelancersByCategory']);
// Freelancer Categories
Route::get('freelancers/categories', [App\Http\Controllers\API\FreelancerCategoryController::class, 'index']);
// Config API
Route::get('config', [App\Http\Controllers\API\ConfigController::class, 'index']);


// Countries and cities
Route::get('countries', [App\Http\Controllers\API\CountryController::class, 'countries']);
Route::get('country/cities', [App\Http\Controllers\API\CountryController::class, 'cities']);
Route::get('/banner',[App\Http\Controllers\BannerController::class,'userBanner']);

// Authentication APIs
Route::prefix('auth')->group(function (): void {
    // Login and Register
    Route::post('register', [App\Http\Controllers\API\Auth\AuthController::class, 'register']);
    Route::post('login', [App\Http\Controllers\API\Auth\AuthController::class, 'login']);
    Route::post('social-login', [App\Http\Controllers\API\Auth\AuthController::class, 'socialLogin']);
    // Logout
    Route::post('logout', [App\Http\Controllers\API\Auth\AuthController::class, 'logout'])->middleware('auth:sanctum');
    // Reset Password
    Route::post('forgot-password', [App\Http\Controllers\API\Auth\PasswordResetController::class, 'forgotPassword']);
    Route::post('verify-token', [App\Http\Controllers\API\Auth\PasswordResetController::class, 'verifyToken']);
    Route::put('reset-password', [App\Http\Controllers\API\Auth\PasswordResetController::class, 'resetPassword']);
});
Route::middleware('auth:sanctum')->group(function (): void {

    // Account Management
    Route::prefix('account')->group(function (): void {
        Route::post('delete', [App\Http\Controllers\API\DeleteAccountController::class, 'deleteAccount']);
    });

    // Google Map
    Route::get('mapapi/geocode-api', [App\Http\Controllers\API\GoogleMapController::class, 'geocodeApi']);

    // Users Routs
    Route::get('/user', [App\Http\Controllers\API\UserController::class, 'show']);
    Route::post('/update-profile', [App\Http\Controllers\API\UserController::class, 'update']);
    Route::post('/update-password', [App\Http\Controllers\API\UserController::class, 'updatePassword']);
    Route::post('/temporary-disabled', [App\Http\Controllers\API\UserController::class, 'temporaryDisabled']);
    //TODO::Complete this api
    Route::post('/update-fcm-token', [App\Http\Controllers\API\UserController::class, 'updateFcmToken']);

    // Update Location
    Route::post('/update-location', [App\Http\Controllers\API\UserLocationController::class, 'update']);

    Route::group(['prefix' => 'address'], function (): void {
        Route::get('list', [App\Http\Controllers\API\AddressController::class, 'index']);
        Route::post('store', [App\Http\Controllers\API\AddressController::class, 'store']);
        Route::put('update/{id}', [App\Http\Controllers\API\AddressController::class, 'update']);
        Route::delete('delete/{id}', [App\Http\Controllers\API\AddressController::class, 'destroy']);
    });

    // Freelancer
    Route::prefix('freelancers')->group(function (): void {
        // Freelancers with all details
        Route::get('/', [App\Http\Controllers\API\FreelancerController::class, 'index']);
        Route::get('/show/{id}', [App\Http\Controllers\API\FreelancerController::class, 'show']);
        // get freelancer aganst categories
        // Route::get('/categories/freelancer',[App\Http\Controllers\API\FreelancerController::class,'getFreelancersByCategory']);
        // Get all freelancer by rating
        // Route::get('/categories/freelancer/rating',[App\Http\Controllers\API\FreelancerController::class,'getFreelancersrating']);
        // Get category by Rating 
        // Route::get('/categories/rating',[App\Http\Controllers\API\FreelancerController::class,'getCategoryByRating']);
        // Portfolio
        Route::prefix('portfolio')->group(function (): void {
            Route::get('/', [App\Http\Controllers\API\FreelancerPortfolioController::class, 'index']);
            Route::post('/store', [App\Http\Controllers\API\FreelancerPortfolioController::class, 'store']);
            Route::post('/delete', [App\Http\Controllers\API\FreelancerPortfolioController::class, 'delete']);
        });

        // Freelancer Request
        Route::post('/register', [App\Http\Controllers\API\FreelancerRequestController::class, 'index']);
        // Freelancer Categories
        // Route::get('/categories', [App\Http\Controllers\API\FreelancerCategoryController::class, 'index']);

        // Bookings
        Route::prefix('bookings')->group(function (): void {
            Route::get('/', [App\Http\Controllers\API\FreelancerBookingController::class, 'index']);
        });
    });

    Route::prefix('bookings')->group(function (): void {
        // Bookings User Side
        Route::get('/', [App\Http\Controllers\API\BookingController::class, 'index']);
        Route::get('/show/{id?}', [App\Http\Controllers\API\BookingController::class, 'show']);
        Route::post('/create', [App\Http\Controllers\API\BookingController::class, 'create']);
        Route::post('/delete/attachment', [App\Http\Controllers\API\BookingController::class, 'deleteAttachment']);
        Route::post('/update', [App\Http\Controllers\API\BookingController::class, 'update']);
    });


    // Review
    Route::prefix('reviews')->group(function (): void {
        Route::post('/store', [App\Http\Controllers\API\ReviewController::class, 'store']);
        Route::get('/freelancer/{freelancer_id?}', [App\Http\Controllers\API\ReviewController::class, 'freelancerReviews']);
        Route::get('/user/{user_id?}', [App\Http\Controllers\API\ReviewController::class, 'userReviews']);
    });

    // Chat
    Route::prefix('chats')->group(function (): void {
        Route::get('/', [App\Http\Controllers\API\Chat\ChatController::class, 'index']);
        Route::post('/', [App\Http\Controllers\API\Chat\ChatController::class, 'store']);
        Route::get('/{chat}', [App\Http\Controllers\API\Chat\ChatController::class, 'show']);
        Route::delete('/{chat}', [App\Http\Controllers\API\Chat\ChatController::class, 'destroy']);

        // Chat Message Endpoints
        Route::get('/{chat}/messages', [App\Http\Controllers\API\Chat\ChatMessageController::class, 'index']);
        Route::post('/{chat}/messages', [App\Http\Controllers\API\Chat\ChatMessageController::class, 'store']);
    });

    Route::group(['prefix' => 'notifications'], function (): void {
        Route::get('/', [App\Http\Controllers\API\NotificationController::class, 'index']);
    });


    // Test Pusher Routes
    Illuminate\Support\Facades\Broadcast::routes(['middleware' => ['auth:sanctum']]);

    Route::post('/pusher/auth', function (Illuminate\Http\Request $request) {
        // if ( ! auth()->check()) {
        //     return response()->json(['message' => 'Unauthorized'], 403);
        // }

        return Illuminate\Support\Facades\Broadcast::auth($request);
    });
});
