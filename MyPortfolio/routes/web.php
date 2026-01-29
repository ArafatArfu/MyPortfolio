<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::post('/contact', [PortfolioController::class, 'contact'])->name('contact.store');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Password reset routes (OTP-based)
Route::get('/password/reset', [AuthController::class, 'showResetRequestForm'])->name('password.request');
Route::post('/password/email', [AuthController::class, 'sendResetCode'])->name('password.email');
Route::get('/password/verify-code', [AuthController::class, 'showVerifyCodeForm'])->name('password.verify');
Route::post('/password/verify-code', [AuthController::class, 'verifyCode'])->name('password.verify.code');
Route::get('/password/reset/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [AuthController::class, 'resetPassword'])->name('password.update');

// Admin routes (protected)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');

    // Skills routes
    Route::resource('/skills', \App\Http\Controllers\Admin\SkillController::class);

    // Projects routes
    Route::resource('/projects', \App\Http\Controllers\Admin\ProjectController::class);
    
    // Project gallery image routes
    Route::post('/projects/{project}/gallery', [\App\Http\Controllers\Admin\ProjectController::class, 'addGalleryImage'])->name('projects.gallery.store');
    Route::delete('/gallery-images/{image}', [\App\Http\Controllers\Admin\ProjectController::class, 'deleteGalleryImage'])->name('gallery-images.destroy');
    Route::put('/gallery-images/{image}/primary', [\App\Http\Controllers\Admin\ProjectController::class, 'setPrimaryImage'])->name('gallery-images.primary');

    // Education routes
    Route::resource('/education', \App\Http\Controllers\Admin\EducationController::class);

    // Experience routes
    Route::resource('/experience', \App\Http\Controllers\Admin\ExperienceController::class);

    // Training routes
    Route::resource('/training', \App\Http\Controllers\Admin\TrainingController::class);

    // Contact messages routes
    Route::get('/messages', [\App\Http\Controllers\Admin\ContactMessageController::class, 'index'])->name('messages');
    Route::get('/messages/{message}', [\App\Http\Controllers\Admin\ContactMessageController::class, 'show'])->name('messages.show');
    Route::put('/messages/{message}', [\App\Http\Controllers\Admin\ContactMessageController::class, 'updateStatus'])->name('messages.update');
    Route::delete('/messages/{message}', [\App\Http\Controllers\Admin\ContactMessageController::class, 'destroy'])->name('messages.destroy');

    // Social links routes
    Route::resource('/social-links', \App\Http\Controllers\Admin\SocialLinkController::class);

    // User management routes
    Route::resource('/users', \App\Http\Controllers\Admin\UserController::class);
    Route::put('/users/{user}/password', [\App\Http\Controllers\Admin\UserController::class, 'updatePassword'])->name('users.password');
});
