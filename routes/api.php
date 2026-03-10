<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\Api\ReviewController as ApiReviewController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Api\AdminAPIController;

/*
|--------------------------------------------------------------------------
| API ROUTES - RESTFUL v1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // ============ PUBLIC ROUTES ============

    // Home page data
    Route::get('home', [HomeController::class, 'getHomeData']);
    Route::get('home/featured-services', [HomeController::class, 'getFeaturedServices']);
    Route::get('home/featured-products', [HomeController::class, 'getFeaturedProducts']);
    Route::get('home/stats', [HomeController::class, 'getStats']);

    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('register/verify-otp', [AuthController::class, 'verifyRegistrationOtp']);
        Route::post('register/finalize', [AuthController::class, 'finalizeRegistration']);
        Route::post('register/resend-otp', [AuthController::class, 'resendRegistrationOtp']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('verify-forgot-password-otp', [AuthController::class, 'verifyForgotPasswordOtp']);
        Route::post('reset-password', [AuthController::class, 'resetPassword']);
    });

    // Categories
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{id}', [CategoryController::class, 'show']);
    Route::get('categories/{id}/items', [ServiceProductController::class, 'byCategory']);

    // Services & Products
    Route::get('services-products', [ServiceProductController::class, 'index']);
    Route::get('services-products/{id}', [ServiceProductController::class, 'show']);
    Route::get('services', [ServiceProductController::class, 'services']);
    Route::get('products', [ServiceProductController::class, 'products']);
    Route::get('live-search', [ServiceProductController::class, 'liveSearch']);

    // Legacy routes support
    Route::get('search', [ServiceController::class, 'search']);

    // Contact form (public route)
    Route::post('contact', [ContactController::class, 'store']);

    // ============ PROTECTED ROUTES (Require Authentication) ============

    // Cart management (public routes - session based, no token required)
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'getCart']);
        Route::get('count', [CartController::class, 'getCount']);
        Route::post('items', [CartController::class, 'add']);
        Route::put('items', [CartController::class, 'update']);
        Route::delete('items/{id}', [CartController::class, 'remove']);
        Route::delete('clear', [CartController::class, 'clear']);
    });

    Route::middleware(['auth:sanctum'])->group(function () {

        // Auth management
        Route::prefix('auth')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('profile', [AuthController::class, 'getProfile']);
            Route::get('check-token', [AuthController::class, 'checkToken']);
            Route::put('profile', [AuthController::class, 'updateProfile']);
            Route::post('change-password', [AuthController::class, 'changePassword']);
            Route::post('change-password/send-otp', [AuthController::class, 'sendChangePasswordOtp']);
            Route::post('change-password/verify-otp', [AuthController::class, 'verifyChangePasswordOtp']);
        });

        // Pet management (RESTful Resource)
        Route::get('pets/breeds', [PetController::class, 'getBreeds']); // Must be before resource routes
        Route::apiResource('pets', PetController::class)->names([
            'index' => 'api.pets.index',
            'show' => 'api.pets.show',
            'store' => 'api.pets.store',
            'update' => 'api.pets.update',
            'destroy' => 'api.pets.destroy',
        ]);

        // Order management
        Route::prefix('orders')->group(function () {
            Route::get('/', [OrderController::class, 'listOrders']);
            Route::post('/', [OrderController::class, 'checkout']);
            Route::get('{id}', [OrderController::class, 'show']);
        });

        // Payment management
        Route::prefix('payment')->group(function () {
            Route::post('vnpay', [PaymentController::class, 'vnpay_payment']);
            Route::post('retry', [PaymentController::class, 'retryPayment']);
        });

        // Booking management
        Route::prefix('bookings')->group(function () {
            Route::get('/', [BookingController::class, 'myBookings']);
            Route::post('/', [BookingController::class, 'book']);
            Route::post('/create', [BookingController::class, 'createDirectBooking']);
            Route::get('/{id}', [BookingController::class, 'show']);
            Route::post('/{id}/cancel', [BookingController::class, 'cancel']);
        });

        // Review management
        Route::prefix('reviews')->group(function () {
            Route::get('my-reviews', [ApiReviewController::class, 'getMyReviews']);
            Route::post('/', [ReviewController::class, 'add']);
        });

        // Health Records (BenhAn) - Customer API
        Route::prefix('pets')->group(function () {
            Route::get('{petId}/benh-an', [PetController::class, 'getPetHealthRecords']);
        });
        Route::get('benh-an/{id}', [PetController::class, 'showHealthRecord']);
    });

    // ============ ADMIN ROUTES ============

    Route::middleware(['check.admin'])->prefix('admin')->group(function () {

        // Dashboard & Reports
        Route::prefix('dashboard')->group(function () {
            Route::get('stats', [\App\Http\Controllers\Admin\AdminController::class, 'getDashboardStats']);
            Route::get('recent-orders', [\App\Http\Controllers\Admin\AdminController::class, 'getRecentOrders']);
            Route::get('revenue-chart', [\App\Http\Controllers\Admin\AdminController::class, 'getRevenueChart']);
            Route::get('daily-revenue', [\App\Http\Controllers\Admin\AdminController::class, 'getDailyRevenue']);
            Route::get('top-products', [\App\Http\Controllers\Admin\AdminController::class, 'getTopProducts']);
            Route::get('orders-by-status', [\App\Http\Controllers\Admin\AdminController::class, 'getOrdersByStatus']);
            Route::get('expenses-by-type', [\App\Http\Controllers\Admin\AdminController::class, 'getExpensesByType']);
            Route::get('new-customers', [\App\Http\Controllers\Admin\AdminController::class, 'getNewCustomers']);
        });

        // Users Management
        Route::prefix('users')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\Admin\UserAPIController::class, 'index']);
            Route::get('roles', [\App\Http\Controllers\Api\Admin\UserAPIController::class, 'getRoles']);
            Route::get('{id}', [\App\Http\Controllers\Api\Admin\UserAPIController::class, 'show']);
            Route::post('/', [\App\Http\Controllers\Api\Admin\UserAPIController::class, 'store']);
            Route::put('{id}', [\App\Http\Controllers\Api\Admin\UserAPIController::class, 'update']);
            Route::delete('{id}', [\App\Http\Controllers\Api\Admin\UserAPIController::class, 'destroy']);
        });

        Route::get('reports', [AdminAPIController::class, 'reports']);

        // Users Management
        Route::prefix('users')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\Admin\UserAPIController::class, 'index']);
            Route::post('/', [\App\Http\Controllers\Api\Admin\UserAPIController::class, 'store']);
            Route::get('roles', [\App\Http\Controllers\Api\Admin\UserAPIController::class, 'getRoles']);
            Route::get('{id}', [\App\Http\Controllers\Api\Admin\UserAPIController::class, 'show']);
            Route::put('{id}', [\App\Http\Controllers\Api\Admin\UserAPIController::class, 'update']);
            Route::delete('{id}', [\App\Http\Controllers\Api\Admin\UserAPIController::class, 'destroy']);
        });

        // Categories (Loại dịch vụ) - RESTful
        Route::prefix('categories')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\Admin\CategoryAPIController::class, 'index']);
            Route::post('/', [\App\Http\Controllers\Api\Admin\CategoryAPIController::class, 'store']);
            Route::get('{id}', [\App\Http\Controllers\Api\Admin\CategoryAPIController::class, 'show']);
            Route::put('{id}', [\App\Http\Controllers\Api\Admin\CategoryAPIController::class, 'update']);
            Route::delete('{id}', [\App\Http\Controllers\Api\Admin\CategoryAPIController::class, 'destroy']);
        });

        // Products/Services - RESTful
        Route::prefix('products')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\Admin\ProductAPIController::class, 'index']);
            Route::post('/', [\App\Http\Controllers\Api\Admin\ProductAPIController::class, 'store']);
            Route::get('categories', [\App\Http\Controllers\Api\Admin\ProductAPIController::class, 'getCategories']);
            Route::get('{id}', [\App\Http\Controllers\Api\Admin\ProductAPIController::class, 'show']);
            Route::put('{id}', [\App\Http\Controllers\Api\Admin\ProductAPIController::class, 'update']);
            Route::delete('{id}', [\App\Http\Controllers\Api\Admin\ProductAPIController::class, 'destroy']);
        });

        // Vaccines
        Route::prefix('vaccines')->group(function () {
            Route::get('/', [AdminAPIController::class, 'vaccines']);
            Route::post('/', [AdminAPIController::class, 'storeVaccine']);
            Route::put('{id}', [AdminAPIController::class, 'updateVaccine']);
            Route::delete('{id}', [AdminAPIController::class, 'deleteVaccine']);
            Route::get('expiring', [\App\Http\Controllers\Admin\VaccineController::class, 'expiringSoon']);
            Route::get('expired', [\App\Http\Controllers\Admin\VaccineController::class, 'expired']);
        });

        // Expenses (Chi phí)
        Route::prefix('expenses')->group(function () {
            Route::get('/', [AdminAPIController::class, 'expenses']);
        });

        // Promotions
        Route::prefix('promotions')->group(function () {
            Route::get('/', [AdminAPIController::class, 'promotions']);
            Route::get('{id}', [AdminAPIController::class, 'showPromotion']);
            Route::post('/', [AdminAPIController::class, 'storePromotion']);
            Route::put('{id}', [AdminAPIController::class, 'updatePromotion']);
            Route::delete('{id}', [AdminAPIController::class, 'deletePromotion']);
        });

        // Customers
        Route::prefix('customers')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\Admin\CustomerAPIController::class, 'index']);
            Route::get('statistics', [\App\Http\Controllers\Api\Admin\CustomerAPIController::class, 'getStatistics']);
            Route::get('{id}', [\App\Http\Controllers\Api\Admin\CustomerAPIController::class, 'show']);
            Route::put('{id}', [\App\Http\Controllers\Api\Admin\CustomerAPIController::class, 'update']);
            Route::delete('{id}', [\App\Http\Controllers\Api\Admin\CustomerAPIController::class, 'destroy']);
        });

        // Pets (Admin view)
        Route::prefix('pets')->group(function () {
            Route::get('/', [AdminAPIController::class, 'pets']);
            Route::post('/', [AdminAPIController::class, 'storePet']);
            Route::put('{id}', [AdminAPIController::class, 'updatePet']);
            Route::delete('{id}', [AdminAPIController::class, 'deletePet']);
        });

        // Medical Records (BenhAn) - Admin API
        Route::prefix('medical-records')->group(function () {
            Route::get('/', [AdminAPIController::class, 'medicalRecords']);
            Route::get('{id}', [AdminAPIController::class, 'showMedicalRecord']);
            Route::post('/', [AdminAPIController::class, 'storeMedicalRecord']);
            Route::put('{id}', [AdminAPIController::class, 'updateMedicalRecord']);
            Route::delete('{id}', [AdminAPIController::class, 'deleteMedicalRecord']);
        });

        // Orders
        Route::prefix('orders')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\Admin\OrderAPIController::class, 'index']);
            Route::get('statistics', [\App\Http\Controllers\Api\Admin\OrderAPIController::class, 'getStatistics']);
            Route::get('{id}', [\App\Http\Controllers\Api\Admin\OrderAPIController::class, 'show']);
            Route::put('{id}/status', [\App\Http\Controllers\Api\Admin\OrderAPIController::class, 'updateStatus']);
            Route::delete('{id}', [\App\Http\Controllers\Api\Admin\OrderAPIController::class, 'destroy']);
        });

        // Reviews
        Route::prefix('reviews')->group(function () {
            Route::get('/', [AdminAPIController::class, 'reviews']);
            Route::post('{id}/approve', [AdminAPIController::class, 'approveReview']);
            Route::delete('{id}', [AdminAPIController::class, 'deleteReview']);
        });

        // Inventory
        Route::prefix('inventories')->group(function () {
            Route::get('/', [AdminAPIController::class, 'inventories']);
            Route::put('{id}', [AdminAPIController::class, 'updateInventory']);
        });

        // Vaccination Schedules
        Route::prefix('vaccination-schedules')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\VaccinationScheduleController::class, 'index']);
            Route::post('/', [\App\Http\Controllers\Admin\VaccinationScheduleController::class, 'store']);
            Route::get('{id}', [\App\Http\Controllers\Admin\VaccinationScheduleController::class, 'show']);
            Route::put('{id}', [\App\Http\Controllers\Admin\VaccinationScheduleController::class, 'update']);
            Route::delete('{id}', [\App\Http\Controllers\Admin\VaccinationScheduleController::class, 'destroy']);
            Route::get('breed/{breedId}', [\App\Http\Controllers\Admin\VaccinationScheduleController::class, 'getByBreed']);
        });

        // Appointments (Đặt lịch)
        Route::prefix('appointments')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\Admin\AppointmentAPIController::class, 'index']);
            Route::get('statistics', [\App\Http\Controllers\Api\Admin\AppointmentAPIController::class, 'getStatistics']);
            Route::get('{id}', [\App\Http\Controllers\Api\Admin\AppointmentAPIController::class, 'show']);
            Route::put('{id}/status', [\App\Http\Controllers\Api\Admin\AppointmentAPIController::class, 'updateStatus']);
            Route::delete('{id}', [\App\Http\Controllers\Api\Admin\AppointmentAPIController::class, 'destroy']);
        });
    });
});
