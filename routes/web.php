<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TaskController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\AdminCommunicationController;

use App\Http\Controllers\UserAuthController;
use App\Http\Controllers\VolunteerDashboardController;
use App\Http\Controllers\VolunteerTaskController;
use App\Http\Controllers\VolunteerAvailabilityController;
use App\Http\Controllers\VolunteerCommunicationController;
use App\Http\Controllers\VolunteerProfileController;
use App\Http\Controllers\VolunteerNotificationController;
use App\Http\Controllers\VolunteerCertificateController;
use App\Http\Controllers\VolunteerApiTestController;

/*
|--------------------------------------------------------------------------
| ADMIN AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', fn () => view('admin.admin_login'))
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');

    // VOLUNTEER CRUD
    Route::get('/volunteers', [VolunteerController::class, 'index'])->name('volunteers.index');
    Route::post('/volunteers', [VolunteerController::class, 'store'])->name('volunteers.store');
    Route::put('/volunteers/{id}', [VolunteerController::class, 'update'])->name('volunteers.update');
    Route::delete('/volunteers/{id}', [VolunteerController::class, 'destroy'])->name('volunteers.destroy');

    // TASK CRUD
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::get('/tasks/{id}/proof', [TaskController::class, 'proof'])->name('tasks.proof');

    Route::post('/tasks/{id}/approve-hours', [TaskController::class, 'approveHours'])
        ->name('tasks.approveHours');

    // AVAILABILITY
    Route::get('/availability', [AvailabilityController::class, 'index'])
        ->name('admin.availability');

    Route::delete('/availability/{id}', [AvailabilityController::class, 'destroy'])
        ->name('admin.availability.delete');

    // REPORTS
    Route::get('/reports', [ReportsController::class, 'index'])->name('admin.reports');

    // COMMUNICATION
    Route::get('/communication', [AdminCommunicationController::class, 'index'])
        ->name('admin.communication');

    Route::get('/communication/open/{volunteer}', [AdminCommunicationController::class, 'open'])
        ->name('admin.communication.open');

    Route::post('/communication/send', [AdminCommunicationController::class, 'send'])
        ->name('admin.communication.send');

    
    // ✅ EDIT + DELETE routes
    Route::put('/communication/message/{message}', [AdminCommunicationController::class, 'updateMessage'])
    ->name('admin.communication.message.update');

    Route::delete('/communication/message/{message}', [AdminCommunicationController::class, 'deleteMessage'])
    ->name('admin.communication.message.delete');

});

/*
|--------------------------------------------------------------------------
| VOLUNTEER AUTH ROUTES (Blade pages)
|--------------------------------------------------------------------------
*/
Route::prefix('volunteer')->group(function () {

    Route::get('/login', fn () => view('user.volunteer_login'))
        ->name('volunteer.login');

    Route::post('/login', [UserAuthController::class, 'login'])
        ->name('volunteer.login.submit');

    Route::get('/register', fn () => view('user.registration'))
        ->name('volunteer.register');

    Route::post('/register', [UserAuthController::class, 'register'])
        ->name('volunteer.register.submit');

    Route::post('/logout', [UserAuthController::class, 'logout'])
        ->name('volunteer.logout');
});

/*
|--------------------------------------------------------------------------
| VOLUNTEER PROTECTED ROUTES (API-token session based)
|--------------------------------------------------------------------------
*/
Route::prefix('volunteer')->middleware('volunteer.api')->group(function () {

    // ✅ API INTEGRATION TEST ROUTE
    Route::get('/api-test/me', [VolunteerApiTestController::class, 'testMe'])
        ->name('volunteer.api.test.me');

    // HOME
    Route::get('/home', [VolunteerDashboardController::class, 'index'])
        ->name('volunteer.home');

    // TASKS
    Route::get('/tasks', [VolunteerTaskController::class, 'index'])
        ->name('volunteer.tasks');

    Route::post('/tasks/{id}/accept', [VolunteerTaskController::class, 'accept'])
        ->name('volunteer.tasks.accept');

    Route::post('/tasks/{id}/decline', [VolunteerTaskController::class, 'decline'])
        ->name('volunteer.tasks.decline');

    Route::post('/tasks/{id}/progress', [VolunteerTaskController::class, 'updateProgress'])
        ->name('volunteer.tasks.progress');

    Route::post('/tasks/{id}/proof', [VolunteerTaskController::class, 'submitProof'])
        ->name('volunteer.tasks.proof');

    // AVAILABILITY
    Route::get('/availability', [VolunteerAvailabilityController::class, 'index'])
        ->name('volunteer.availability');

    Route::post('/availability', [VolunteerAvailabilityController::class, 'storeOrUpdate'])
        ->name('volunteer.availability.save');

    // COMMUNICATION
    Route::get('/communication', [VolunteerCommunicationController::class, 'index'])
    ->name('volunteer.communication');

    Route::get('/communication/open', [VolunteerCommunicationController::class, 'open'])
    ->name('volunteer.communication.open');

    Route::post('/communication/send', [VolunteerCommunicationController::class, 'send'])
    ->name('volunteer.communication.send');

    Route::put('/communication/message/{message}', [VolunteerCommunicationController::class, 'updateMessage'])
    ->name('volunteer.communication.message.update');

    Route::delete('/communication/message/{message}', [VolunteerCommunicationController::class, 'deleteMessage'])
    ->name('volunteer.communication.message.delete');

    // PROFILE
    Route::get('/profile', [VolunteerProfileController::class, 'index'])
        ->name('volunteer.profile');

    Route::post('/profile/update', [VolunteerProfileController::class, 'updateProfile'])
        ->name('volunteer.profile.update');

    Route::post('/profile/bio', [VolunteerProfileController::class, 'updateBio'])
        ->name('volunteer.profile.bio');

    Route::post('/profile/password', [VolunteerProfileController::class, 'changePassword'])
        ->name('volunteer.profile.password');

    Route::post('/profile/emergency', [VolunteerProfileController::class, 'updateEmergency'])
        ->name('volunteer.profile.emergency');

    Route::post('/profile/photo', [VolunteerProfileController::class, 'updatePhoto'])
        ->name('volunteer.profile.photo');

    // NOTIFICATIONS
    Route::get('/notifications', [VolunteerNotificationController::class, 'index'])
        ->name('volunteer.notifications');

    Route::post('/notifications/read', [VolunteerNotificationController::class, 'markRead'])
        ->name('volunteer.notifications.read');

    Route::post('/notifications/read-all', [VolunteerNotificationController::class, 'markAllRead'])
        ->name('volunteer.notifications.readAll');

    // CERTIFICATES
    Route::get('/certificates', [VolunteerCertificateController::class, 'index'])
        ->name('volunteer.certificates');

    Route::get('/certificates/{certificate}/pdf', [VolunteerCertificateController::class, 'pdf'])
        ->name('volunteer.certificates.pdf');
});

/*
|--------------------------------------------------------------------------
| DEBUG ROUTE (outside groups)
|--------------------------------------------------------------------------
*/
Route::get('/debug/session-token', function () {
    return response()->json([
        'has_token' => session()->has('volunteer_api_token'),
        'token' => session('volunteer_api_token'),
        'volunteer' => session('volunteer'),
    ]);
});
