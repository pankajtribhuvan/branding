
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Middleware\AdminMiddleware;

Route::redirect('/', '/admin/login');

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

    });

});
