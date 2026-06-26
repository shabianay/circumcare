<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Admin\TreatmentMethodController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController; // Tambah alias
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\DoctorController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\ArticleController as PublicArticleController; // Tambah alias untuk frontend

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('landing');

/*
|--------------------------------------------------------------------------
| USER AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('auth')->name('user.')->group(function () {
    Route::get('/login',    [UserAuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [UserAuthController::class, 'login'])->name('login.post');
    Route::get('/register', [UserAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [UserAuthController::class, 'register'])->name('register.post');
    Route::post('/logout',  [UserAuthController::class, 'logout'])->name('logout');

    // Tambahkan ini ↓
    Route::get('/forgot-password',        [PasswordResetController::class, 'showForgotForm'])->name('password.forgot');
    Route::post('/forgot-password',       [PasswordResetController::class, 'sendResetLink'])->name('password.forgot.post');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password',        [PasswordResetController::class, 'resetPassword'])->name('password.reset.post');
});

// Alias route name `login` used by auth middleware. Redirect to user login.
Route::get('/login', function () {
    return redirect()->route('user.login');
})->name('login');

/*
|--------------------------------------------------------------------------
| USER DASHBOARD ROUTES (harus login sebagai user)
|--------------------------------------------------------------------------
*/

Route::prefix('dashboard')->name('user.')->middleware(['auth', 'user'])->group(function () {
    Route::get('/',    [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/appointment/{appointment}',
        [UserDashboardController::class, 'appointmentDetail']
    )->name('appointment.detail');
    Route::patch('/appointment/{appointment}/cancel', [UserDashboardController::class, 'cancelAppointment'])->name('appointment.cancel');
    Route::get('/appointment/{appointment}/reschedule', [UserDashboardController::class, 'showRescheduleForm'])->name('appointment.reschedule.form');
    Route::patch('/appointment/{appointment}/reschedule', [UserDashboardController::class, 'rescheduleAppointment'])->name('appointment.reschedule');
    Route::post('/appointment/{appointment}/review', [UserDashboardController::class, 'submitReview'])->name('appointment.review');
    Route::get('/appointment/{appointment}/care-instructions', [UserDashboardController::class, 'careInstructions'])->name('appointment.care-instructions');
    Route::get('/appointment/{appointment}/care-instructions/download', [UserDashboardController::class, 'downloadCareInstructions'])->name('appointment.care-instructions.download');
    Route::get('/medical-record/download', [UserDashboardController::class, 'downloadMedicalRecord'])->name('medical-record.download');
    Route::get('/profile',  [UserDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile',  [UserDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::put('/password', [UserDashboardController::class, 'updatePassword'])->name('profile.password');
});

/*
|--------------------------------------------------------------------------
| BOOKING ROUTES (harus login sebagai user)
|--------------------------------------------------------------------------
*/

// Public booking landing: shows attractive page to guests and redirects
// authenticated users to the real booking index. This avoids auth redirect
// failures when visiting /booking while unauthenticated.
Route::get('/booking', function () {
    if (auth()->check() && auth()->user()->isUser()) {
        return redirect()->route('booking.index');
    }
    return view('booking.landing');
})->name('booking.landing');

Route::prefix('booking')->name('booking.')->middleware(['auth', 'user'])->group(function () {
    Route::get('/',               [BookingController::class, 'index'])->name('index');
    Route::post('/',              [BookingController::class, 'store'])->name('store');
    Route::get('/payment/{code}', [BookingController::class, 'payment'])->name('payment');
    Route::post('/payment/{code}/confirm', [BookingController::class, 'confirmPayment'])->name('payment.confirm');
    Route::get('/success/{code}', [BookingController::class, 'success'])->name('success');
    Route::get('/slots',          [BookingController::class, 'getSlots'])->name('slots');
    Route::get('/doctors',        [BookingController::class, 'getDoctors'])->name('doctors');
    Route::post('/validate-coupon', [BookingController::class, 'validateCoupon'])->name('validate-coupon');
    Route::get('/{code}/check-status', [BookingController::class, 'checkStatus'])->name('check-status');
});

// Midtrans webhook (tidak perlu auth)
Route::post(
    '/payment/notification',
    [BookingController::class, 'paymentNotification']
)->name('payment.notification');

/*
|--------------------------------------------------------------------------
| ADMIN PROTECTED ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::patch('/appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.status');
    Route::patch('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule'])->name('appointments.reschedule');
    Route::post('/appointments/{appointment}/remind', [AppointmentController::class, 'sendReminder'])->name('appointments.remind');
    Route::post('/appointments/{appointment}/pay-remaining', [AppointmentController::class, 'payRemaining'])->name('appointments.pay-remaining');
    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
    Route::get('/export/appointments', [AppointmentController::class, 'exportExcel'])->name('export.appointments');

    // Patients
    Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
    Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
    Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
    Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');

    // Doctors
    Route::resource('doctors', DoctorController::class)->except(['show', 'create', 'edit']);
    Route::patch('/doctors/{doctor}/toggle-status', [DoctorController::class, 'toggleStatus'])->name('doctors.toggle-status');

    // Branches
    Route::resource('branches', BranchController::class)->except(['show', 'create', 'edit']);
    Route::patch('/branches/{branch}/toggle-status', [BranchController::class, 'toggleStatus'])->name('branches.toggle-status');

    // Schedule & Doctor Off-Days
    Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule.index');
    Route::post('/schedule/block', [ScheduleController::class, 'blockSlot'])->name('schedule.block');
    Route::post('/schedule/unblock', [ScheduleController::class, 'unblockSlot'])->name('schedule.unblock');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'exportCsv'])->name('reports.export');

    // Coupons
    Route::resource('coupons', CouponController::class)->only(['index', 'store', 'update', 'destroy']);

    // Audit Logs
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Treatment Methods
    Route::resource('treatment-methods', TreatmentMethodController::class)
        ->only(['index', 'store', 'update', 'destroy']);
    Route::patch('/treatment-methods/{treatmentMethod}/toggle-status', [TreatmentMethodController::class, 'toggleStatus'])
        ->name('treatment-methods.toggle-status');

    // Articles (ADMIN) - menggunakan AdminArticleController
    Route::resource('articles', AdminArticleController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::patch('/articles/{article}/toggle-status', [AdminArticleController::class, 'toggleStatus'])
        ->name('articles.toggle-status');

    // Reviews
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('/reviews/{review}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// PUBLIC ARTICLE ROUTES - menggunakan PublicArticleController
Route::get('/artikel', [PublicArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [PublicArticleController::class, 'show'])->name('articles.show');
