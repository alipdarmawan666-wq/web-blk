<?php

use App\Http\Controllers\ProgramController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Models\User;
use App\Http\Middleware\AdminAuthMiddleware;
use App\Http\Controllers\Participant\DashboardController;
use App\Http\Controllers\Participant\ParticipantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Middleware\ParticipantAuthMiddleware;


Route::get('/make-alip-admin', function () {
    $user = User::where('name', 'Alip User')->first();
    if ($user) {
        $user->role = 'admin';
        $user->is_admin = 1;
        $user->save();
        return "User 'Alip User' is now an admin.";
    }
    return "User 'Alip User' not found.";
});

// Corrected home route to use HomeController
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/kejuruan', [ProgramController::class, 'kejuruan'])->name('kejuruan');

// API route for program search
Route::get('/api/programs/search', [ProgramController::class, 'search'])->name('api.programs.search');

// API route for announcement search
Route::get('/api/announcements/search', [AnnouncementController::class, 'apiSearch'])->name('api.announcements.search');

// Status Check routes
Route::prefix('cek-status')->name('status.')->group(function () {
    Route::get('/', [StatusController::class, 'index'])->name('index');
    Route::post('/', [StatusController::class, 'check'])->name('check');
});


// Rute untuk halaman utama yang menampilkan semua kategori pengumuman
Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcement.index');
// Rute untuk menampilkan semua pengumuman dalam satu kategori
Route::get('/pengumuman/kategori/{kategori}', [AnnouncementController::class, 'category'])->name('announcement.category');
// Rute untuk menampilkan detail satu pengumuman
Route::get('/pengumuman/{announcement}', [AnnouncementController::class, 'show'])->name('announcement.show');

// Registration routes
Route::prefix('pendaftaran')->name('registration.')->group(function () {
    // Step 1: Personal Data
    Route::get('/langkah-1', [RegistrationController::class, 'createStep1'])->name('create.step1');
    Route::post('/langkah-1', [RegistrationController::class, 'storeStep1'])->name('store.step1');
    Route::get('/nik-error', [RegistrationController::class, 'nikError'])->name('nik-error');
    Route::get('/age-error', [RegistrationController::class, 'ageError'])->name('age-error');

    // Step 2: Additional Info
    Route::get('/langkah-2', [RegistrationController::class, 'createStep2'])->name('create.step2');
    Route::post('/langkah-2', [RegistrationController::class, 'storeStep2'])->name('store.step2');

    // Step 3: Document Upload
    Route::get('/langkah-3', [RegistrationController::class, 'createStep3'])->name('create.step3');
    Route::post('/langkah-3', [RegistrationController::class, 'storeStep3'])->name('store.step3');
    
    // Step 4: Confirmation
    Route::get('/konfirmasi', [RegistrationController::class, 'confirmation'])->name('confirmation');
    
    // Final Store
    Route::post('/store', [RegistrationController::class, 'store'])->name('store');
    
    // Success Page
    Route::get('/sukses', [RegistrationController::class, 'success'])->name('success');
});

// Authentication routes
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Email Verification Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/verify-email', EmailVerificationPromptController::class)
                ->name('verification.notice');

    Route::get('/verify-email/{id}/{hash}', VerifyEmailController::class)
                ->middleware(['signed', 'throttle:6,1'])
                ->name('verification.verify');

    Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
                ->middleware('throttle:6,1')
                ->name('verification.send');

    // Profile and Password Update Routes
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
});

// Admin routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'adminauth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Program CRUD routes
    Route::resource('programs', ProgramController::class);

    // Registration verification routes
    Route::get('/verified-registrations', [AdminController::class, 'verifiedRegistrations'])->name('registrations.verified');
    Route::get('/verify-registrations', [AdminController::class, 'verifyRegistrations'])->name('registrations.verify');
    Route::patch('/verify-registrations/{registration}', [AdminController::class, 'updateRegistrationStatus'])->name('registrations.updateStatus');

    // Announcement CRUD routes for Admin
    Route::resource('announcements', AnnouncementController::class);
});

// Participant Dashboard routes
Route::middleware(['auth', \App\Http\Middleware\ParticipantAuthMiddleware::class])->group(function() {
    Route::get('/participant/dashboard', [DashboardController::class, 'index'])->name('participant.dashboard');
    
    Route::get('/participant/announcements', [ParticipantController::class, 'announcements'])->name('participant.announcements');
    Route::get('/participant/announcements/{announcement}', [ParticipantController::class, 'showAnnouncement'])->name('participant.announcement.show');

    Route::prefix('participant/profile')->name('participant.profile.')->group(function () {
        Route::get('/', [ParticipantController::class, 'profile'])->name('index');
        Route::get('/edit-account', [ParticipantController::class, 'editAccount'])->name('edit-account');
        Route::get('/edit-password', [ParticipantController::class, 'editPassword'])->name('edit-password');
        Route::get('/edit-personal-data', [ParticipantController::class, 'editPersonalData'])->name('edit-personal-data');
        Route::patch('/', [ParticipantController::class, 'updatePersonalData'])->name('updatePersonalData');
    });

    Route::get('/participant/program', [ParticipantController::class, 'program'])->name('participant.program');
    Route::get('/participant/certificate', [ParticipantController::class, 'certificate'])->name('participant.certificate');
});
