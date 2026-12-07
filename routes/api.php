<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Controllers\Api\CustomerPlanRequestController;
use App\Http\Controllers\Api\CustomerDashboardController;
use App\Http\Controllers\Api\CustomerAboutUsController;
use App\Http\Controllers\Api\CustomerServiceController;
use App\Http\Controllers\Api\CustomerPhotoGalleryController;
use App\Http\Controllers\Api\CustomerVideoGalleryController;
use App\Http\Controllers\Api\CustomerInquiryController;
use App\Http\Controllers\Api\CustomerProfileController;
use App\Http\Controllers\Api\CustomerPlanController;
// Public routes
Route::prefix('customer')->group(function () {
    Route::post('/register', [CustomerAuthController::class, 'register']);

    Route::post('/login', [CustomerAuthController::class, 'login']);
});

// Public Inquiry Submission
Route::post('/public/{slug}/inquiries', [
    CustomerInquiryController::class,
    'store'
]);

// Protected routes
Route::middleware([
    'auth:sanctum',
    'customer.active',
])->prefix('customer')->group(function () {

// Registered Devices
Route::get('/devices', [
    CustomerAuthController::class,
    'devices'
]);

// Deactivate Registered Device
Route::delete('/devices/{id}', [
    CustomerAuthController::class,
    'deactivateDevice'
]);

    Route::get('/dashboard', [
        CustomerDashboardController::class,
        'index'
    ]);

    Route::get('/profile', [
        CustomerAuthController::class,
        'profile'
    ]);

    // Change Password
    Route::put('/change-password', [
        CustomerAuthController::class,
        'changePassword'
    ]);

    Route::get('/subscription-status', [
        CustomerAuthController::class,
        'subscriptionStatus'
    ]);

    Route::post('/logout', [
        CustomerAuthController::class,
        'logout'
    ]);

        // Plans Listing
    Route::get('/plans', [
        CustomerPlanController::class,
        'index'
    ]);

    // Plan Request - New / Upgrade
    Route::post('/plan-request', [
        CustomerPlanRequestController::class,
        'store'
    ]);

    // About Us - View (Subscription not required)
    Route::get('/about-us', [
        CustomerAboutUsController::class,
        'show'
    ]);

    // About Us - Add
    Route::post('/about-us', [
        CustomerAboutUsController::class,
        'store'
    ])->middleware('subscription.active');

    // About Us - Update
    Route::put('/about-us', [
        CustomerAboutUsController::class,
        'update'
    ])->middleware('subscription.active');

    // About Us - Delete
    Route::delete('/about-us', [
        CustomerAboutUsController::class,
        'destroy'
    ])->middleware('subscription.active');


    // Services CRUD
    Route::get('/services', [
        CustomerServiceController::class, 'index'
    ]);

    Route::post('/services', [
        CustomerServiceController::class, 'store'
    ])->middleware('subscription.active');

    Route::put('/services/{id}', [
        CustomerServiceController::class, 'update'
    ])->middleware('subscription.active');

    Route::delete('/services/{id}', [
        CustomerServiceController::class, 'destroy'
    ])->middleware('subscription.active');

    // Photo Gallery CRUD

    Route::get('/photo-galleries', [
        CustomerPhotoGalleryController::class,
        'index'
    ]);

    Route::post('/photo-galleries', [
        CustomerPhotoGalleryController::class,
        'store'
    ])->middleware('subscription.active');

    Route::put('/photo-galleries/{id}', [
        CustomerPhotoGalleryController::class,
        'update'
    ])->middleware('subscription.active');

    Route::delete('/photo-galleries/{id}', [
        CustomerPhotoGalleryController::class,
        'destroy'
    ])->middleware('subscription.active');

    // Video Gallery CRUD

    Route::get('/video-galleries', [
        CustomerVideoGalleryController::class,
        'index'
    ]);

    Route::post('/video-galleries', [
        CustomerVideoGalleryController::class,
        'store'
    ])->middleware('subscription.active');

    Route::put('/video-galleries/{id}', [
        CustomerVideoGalleryController::class,
        'update'
    ])->middleware('subscription.active');

    Route::delete('/video-galleries/{id}', [
        CustomerVideoGalleryController::class,
        'destroy'
    ])->middleware('subscription.active');
    
    // Customer Inquiry Management
    Route::get('/inquiries', [
        CustomerInquiryController::class,
        'index'
    ]);

    Route::get('/inquiries/{id}', [
        CustomerInquiryController::class,
        'show'
    ]);

    Route::delete('/inquiries/{id}', [
        CustomerInquiryController::class,
        'destroy'
    ])->middleware('subscription.active');

    // Customer Profile Details
    Route::get('/profile-details', [CustomerProfileController::class, 'show']);

    Route::put('/profile-details', [CustomerProfileController::class, 'update'])
        ->middleware('subscription.active');

    

});
