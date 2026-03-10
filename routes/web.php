<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\BenhAnController;
use App\Http\Controllers\ReviewController as CustomerReviewController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\VaccineController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PetController as AdminPetController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\VaccinationScheduleController;
use App\Http\Controllers\Admin\MedicalRecordController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\AppointmentController as AdminAppointmentController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

//
// ====================
//  FRONTEND (Khách hàng)
// ====================
Route::middleware(['web'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // Services/Products routes (public)
    Route::get('services', [HomeController::class, 'allServices'])->name('services.index');
    Route::get('services/{id}', [HomeController::class, 'showService'])->name('services.show');
    Route::get('products/{id}', [HomeController::class, 'showProduct'])->name('products.show');
    Route::get('products', [HomeController::class, 'allProducts'])->name('products.index');
    
    // Static pages
    Route::view('about', 'pages.about')->name('about');
    Route::view('contact', 'pages.contact')->name('contact');
    Route::post('contact', [ContactController::class, 'store'])->name('contact.store');
    
    // API để lấy số lượng giỏ hàng (public endpoint sử dụng session)
    Route::get('api/cart/count', [CartController::class, 'getCount']);
    
    // Route để trigger scheduler tự động (có thể gọi từ external cron service)
    Route::get('schedule/run', [ScheduleController::class, 'run'])->name('schedule.run');

    // Auth routes
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('test-login', function() { return view('auth.test-login'); })->name('test-login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
    // Forgot-password OTP flow (public)
    Route::post('forgot-password/send-otp', [AuthController::class, 'forgotPassword']);
    Route::post('forgot-password/verify-otp', [AuthController::class, 'verifyForgotPasswordOtp']);
    Route::post('forgot-password/reset', [AuthController::class, 'resetPassword']);
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    // Payment callback routes (public - VNPay sẽ gọi)
    Route::get('payment/vnpay/callback', [PaymentController::class, 'vnpayCallback'])->name('payment.vnpay.callback');
    Route::get('payment/success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('payment/failed', [PaymentController::class, 'paymentFailed'])->name('payment.failed');

    // Protected routes
    Route::middleware('auth')->group(function () {
        Route::get('profile', [AuthController::class, 'showProfile'])->name('profile');
        Route::put('profile', [AuthController::class, 'updateProfile'])->name('profile.update');
        Route::get('change-password', [AuthController::class, 'showChangePassword'])->name('change-password');
        Route::post('change-password', [AuthController::class, 'changePassword']);
        // Change-password OTP flow (AJAX)
        Route::post('change-password/send-otp', [AuthController::class, 'sendChangePasswordOtp']);
        Route::post('change-password/verify-otp', [AuthController::class, 'verifyChangePasswordOtp']);
        Route::resource('pets', PetController::class);
        // Frontend pet vaccination schedules (customer-facing)
        Route::get('pets/{pet}/vaccination-schedules', [PetController::class, 'schedules'])->name('pets.vaccination-schedules.index');
        Route::get('pets/vaccination-schedules/{id}', [PetController::class, 'showSchedule'])->name('pets.vaccination-schedules.show');
        // Frontend: show medical records for a pet and record details
        Route::get('pets/{pet}/benh-an', [\App\Http\Controllers\BenhAnController::class, 'index'])->name('pets.benh-an.index');
        Route::get('benh-an/{id}', [\App\Http\Controllers\BenhAnController::class, 'show'])->name('benh-an.show');
        Route::get('cart', [CartController::class, 'index'])->name('cart');
        Route::post('cart/add', [CartController::class, 'add'])->name('cart.add');
        Route::post('cart/update', [CartController::class, 'update'])->name('cart.update');
        Route::delete('cart/remove', [CartController::class, 'remove'])->name('cart.remove');
        Route::post('orders/checkout', [OrderController::class, 'checkout'])->name('checkout');
        Route::get('orders/{id}/print', [OrderController::class, 'print'])->name('orders.print');
        Route::get('orders', [OrderController::class, 'index'])->name('orders');
        
        // Appointments - Đặt lịch khám
        Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
        Route::post('appointments', [AppointmentController::class, 'store'])->name('appointments.store');
        Route::get('appointments/{id}', [AppointmentController::class, 'show'])->name('appointments.show');
        Route::post('appointments/{id}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
        
        // Customer reviews - only for purchased products
        Route::post('reviews', [CustomerReviewController::class, 'store'])->name('reviews.store');
    });
});

//
// ====================
//  ADMIN DASHBOARD
// ====================
Route::prefix('admin')->middleware(['web', 'auth'])->group(function () {
    // ✅ Dashboard (chung cho Admin, Bác sĩ và Nhân viên)
    Route::get('/', [AdminController::class, 'index'])->name('layouts.admin')->middleware('role:Admin,Bác sĩ,Nhân viên');

    // Routes chỉ dành cho Admin
    Route::middleware('role:Admin')->group(function () {
        Route::resource('users', UserController::class)->names('admin.users');
        Route::get('settings', [SettingsController::class, 'index'])->name('admin.settings.index');
        Route::put('settings', [SettingsController::class, 'update'])->name('admin.settings.update');
        Route::post('settings/reset', [SettingsController::class, 'reset'])->name('admin.settings.reset');
    });

    // Routes cho Admin, Bác sĩ và Nhân viên
    Route::middleware('role:Admin,Bác sĩ,Nhân viên')->group(function () {
        Route::resource('categories', CategoryController::class)->names('admin.categories');
        Route::resource('products', ProductController::class)->names('admin.products');
        
        // Promotions - index and show for all roles (Bác sĩ included)
        Route::get('promotions', [PromotionController::class, 'index'])->name('admin.promotions.index');
        
        // Vaccine routes
        Route::resource('vaccines', VaccineController::class)->names('admin.vaccines');
        Route::get('vaccines-expiring', [VaccineController::class, 'expiringSoon'])->name('admin.vaccines.expiring');
        Route::get('vaccines-expired', [VaccineController::class, 'expired'])->name('admin.vaccines.expired');
        
        // Vaccination Schedule routes
        Route::resource('vaccination-schedules', VaccinationScheduleController::class)->names('admin.vaccination-schedules');
        Route::get('vaccination-schedules/breed/{breedId}', [VaccinationScheduleController::class, 'getByBreed'])->name('admin.vaccination-schedules.by-breed');
        
        Route::resource('customers', CustomerController::class)->names('admin.customers');
    // Pets - use web pages but actions will call RESTful admin API
    Route::get('pets/{pet}/confirm-delete', [AdminPetController::class, 'confirmDelete'])->name('admin.pets.confirmDelete');
    Route::resource('pets', AdminPetController::class)->names('admin.pets');
        Route::resource('reviews', ReviewController::class)->only(['index', 'destroy'])->names('admin.reviews');
        Route::resource('inventories', InventoryController::class)->only(['index', 'update'])->names('admin.inventories');
        Route::get('inventories/low-stock', [InventoryController::class, 'getLowStock'])->name('admin.inventories.low-stock');

        // ✅ Expenses (Chi phí)
        Route::resource('expenses', ExpenseController::class)->names('admin.expenses');
    });

    // Routes chỉ cho Admin và Nhân viên (không cho Bác sĩ)
    Route::middleware('role:Admin,Nhân viên')->group(function () {
        // Promotions - create, store, edit, update, destroy (must be before {promotion} wildcard)
        Route::get('promotions/create', [PromotionController::class, 'create'])->name('admin.promotions.create');
        Route::post('promotions', [PromotionController::class, 'store'])->name('admin.promotions.store');
        Route::get('promotions/{promotion}/edit', [PromotionController::class, 'edit'])->name('admin.promotions.edit');
        Route::put('promotions/{promotion}', [PromotionController::class, 'update'])->name('admin.promotions.update');
        Route::delete('promotions/{promotion}', [PromotionController::class, 'destroy'])->name('admin.promotions.destroy');
    });
    
    // Routes cho Admin, Bác sĩ và Nhân viên (tiếp tục) - show route after specific routes
    Route::middleware('role:Admin,Bác sĩ,Nhân viên')->group(function () {
        // Promotions - show (must be after create/edit routes)
        Route::get('promotions/{promotion}', [PromotionController::class, 'show'])->name('admin.promotions.show');
    });

    // Routes cho Admin, Bác sĩ và Nhân viên (tiếp tục)
    Route::middleware('role:Admin,Bác sĩ,Nhân viên')->group(function () {
        // ✅ Orders (cho cả Admin và Nhân viên)
        Route::get('orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
        Route::get('orders/search', [AdminOrderController::class, 'search'])->name('admin.orders.search');
        Route::get('orders/{id}/print', [AdminOrderController::class, 'print'])->name('admin.orders.print');
        Route::get('orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
        Route::put('orders/{id}', [AdminOrderController::class, 'update'])->name('admin.orders.update');
        Route::delete('orders/{id}', [AdminOrderController::class, 'destroy'])->name('admin.orders.destroy');
        
        // ✅ Appointments - Quản lý đặt lịch (cho cả Admin và Nhân viên)
        Route::get('appointments', [AdminAppointmentController::class, 'index'])->name('admin.appointments.index');
        Route::get('appointments/{id}', [AdminAppointmentController::class, 'show'])->name('admin.appointments.show');
        Route::put('appointments/{id}', [AdminAppointmentController::class, 'update'])->name('admin.appointments.update');
        Route::delete('appointments/{id}', [AdminAppointmentController::class, 'destroy'])->name('admin.appointments.destroy');
    });

    // ✅ Medical Records (Hồ sơ sức khỏe) - chỉ cho Admin và Bác sĩ
    Route::middleware('role:Admin,Bác sĩ')->group(function () {
        Route::resource('medical-records', MedicalRecordController::class)->names('admin.medical-records');
        Route::post('medical-records/{id}/diagnosis', [MedicalRecordController::class, 'storeDiagnosis'])->name('admin.medical-records.diagnosis.store');
        Route::put('diagnosis/{id}', [MedicalRecordController::class, 'updateDiagnosis'])->name('admin.diagnosis.update');
        Route::delete('diagnosis/{id}', [MedicalRecordController::class, 'destroyDiagnosis'])->name('admin.diagnosis.destroy');
        Route::post('medical-records/{id}/prescription', [MedicalRecordController::class, 'storePrescription'])->name('admin.medical-records.prescription.store');
        Route::put('prescription/{id}', [MedicalRecordController::class, 'updatePrescription'])->name('admin.prescription.update');
        Route::delete('prescription/{id}', [MedicalRecordController::class, 'destroyPrescription'])->name('admin.prescription.destroy');
        Route::post('medical-records/{id}/test-result', [MedicalRecordController::class, 'storeTestResult'])->name('admin.medical-records.test-result.store');
        Route::put('test-result/{id}', [MedicalRecordController::class, 'updateTestResult'])->name('admin.test-result.update');
        Route::delete('test-result/{id}', [MedicalRecordController::class, 'destroyTestResult'])->name('admin.test-result.destroy');
        Route::post('medical-records/{id}/follow-up', [MedicalRecordController::class, 'storeFollowUp'])->name('admin.medical-records.follow-up.store');
        Route::put('follow-up/{id}', [MedicalRecordController::class, 'updateFollowUp'])->name('admin.follow-up.update');
        Route::put('follow-up/{id}/status', [MedicalRecordController::class, 'updateFollowUpStatus'])->name('admin.follow-up.update-status');
        Route::delete('follow-up/{id}', [MedicalRecordController::class, 'destroyFollowUp'])->name('admin.follow-up.destroy');
        Route::get('medical-records/{id}/print', [MedicalRecordController::class, 'print'])->name('admin.medical-records.print');
    });

    // ✅ Reports (chỉ cho Admin)
    Route::get('reports', [ReportController::class, 'index'])->name('admin.reports.index')->middleware('role:Admin');
    Route::get('reports/export', [ReportController::class, 'export'])->name('admin.reports.export')->middleware('role:Admin');

    // ✅ Admin Profile & Change Password
    Route::get('profile', [AuthController::class, 'adminProfile'])->name('admin.profile');
    Route::put('profile', [AuthController::class, 'updateAdminProfile'])->name('admin.profile.update');
    Route::get('change-password', [AuthController::class, 'adminChangePasswordForm'])->name('admin.change-password');
    Route::put('change-password', [AuthController::class, 'updateAdminPassword'])->name('admin.change-password.update');

    // ✅ Logout admin
    Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');
    });
