
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\CustomerPlanRequestController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\CustomerSubscriptionController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\PublicWebsiteController;


Route::redirect('/', '/admin/login');


// Public Customer Website
Route::get('/{slug}', [PublicWebsiteController::class, 'show'])
    ->where('slug', '[A-Za-z0-9-]+')
    ->name('public.website');


Route::prefix('admin')->name('admin.')->group(function () {

    // Admin Login
    Route::middleware('guest')->group(function () {
        Route::get('/login', [LoginController::class, 'showLogin'])
            ->name('login');

        Route::post('/login', [LoginController::class, 'login'])
            ->name('login.submit');
    });

    // Protected Admin Routes
    Route::middleware(AdminMiddleware::class)->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Logout
        Route::post('/logout', [LoginController::class, 'logout'])
            ->name('logout');

        // Plan Management
        Route::prefix('plans')->name('plans.')->group(function () {

            Route::get('/', [PlanController::class, 'index'])
                ->name('index');

            Route::get('/create', [PlanController::class, 'create'])
                ->name('create');

            Route::post('/', [PlanController::class, 'store'])
                ->name('store');

            Route::get('/{plan}/edit', [PlanController::class, 'edit'])
                ->name('edit');

            Route::put('/{plan}', [PlanController::class, 'update'])
                ->name('update');

            Route::patch('/{plan}/toggle-status', [PlanController::class, 'toggleStatus'])
                ->name('toggle-status');

            Route::delete('/{plan}', [PlanController::class, 'destroy'])
                ->name('destroy');
        });

        // Customer Plan Requests
        Route::prefix('plan-requests')->name('plan-requests.')->group(function () {

            Route::get('/', [CustomerPlanRequestController::class, 'index'])
                ->name('index');

            Route::get('/{planRequest}', [CustomerPlanRequestController::class, 'show'])
                ->name('show');
            
            Route::post('/{planRequest}/payment', [CustomerPlanRequestController::class, 'storePayment'])
                ->name('payment.store');

                // Approve Plan Request
                Route::post('/{planRequest}/approve', [CustomerPlanRequestController::class, 'approve'])
                    ->name('approve');

                
                // Reject Plan Request
                Route::post('/{planRequest}/reject', [CustomerPlanRequestController::class, 'reject'])
                    ->name('reject');

                // Cancel Plan Request
                Route::post('/{planRequest}/cancel', [CustomerPlanRequestController::class, 'cancel'])
                    ->name('cancel');
                    
                });

        // Customer Management
        Route::prefix('customers')->name('customers.')->group(function () {

            Route::get('/', [CustomerController::class, 'index'])
                ->name('index');
            
            Route::get('/{customer}', [CustomerController::class, 'show'])
                ->name('show');

            Route::post('/{customer}/toggle-account-status', [CustomerController::class, 'toggleAccountStatus'])
                ->name('toggle-account-status');

            Route::post('/{customer}/toggle-website-status', [CustomerController::class, 'toggleWebsiteStatus'])
                ->name('toggle-website-status');

        });

        // Subscription Management
        Route::prefix('subscriptions')->name('subscriptions.')->group(function () {

            Route::get('/', [CustomerSubscriptionController::class, 'index'])
                ->name('index');

            Route::get('/{subscription}', [CustomerSubscriptionController::class, 'show'])
                ->name('show');

            Route::patch('/{subscription}/cancel', [CustomerSubscriptionController::class, 'cancel'])
                ->name('cancel');

        });

        
        // Finance Management
        Route::prefix('finance')->name('finance.')->group(function () {

            // Finance Overview
            Route::get('/', [FinanceController::class, 'index'])
                ->name('index');

            // Payments Collected
            Route::get('/payments', [FinanceController::class, 'payments'])
                ->name('payments');

            Route::get('/payments/pdf', [FinanceController::class, 'paymentPdf'])
                ->name('payments.pdf');

            // Refunds
            Route::get('/refunds', [FinanceController::class, 'refunds'])
                ->name('refunds');

            Route::get('/refunds/pdf', [FinanceController::class, 'refundPdf'])
                ->name('refunds.pdf');

        });


    });

});
