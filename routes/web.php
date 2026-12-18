<?php

use App\Http\Controllers\Admin as Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Company as Company;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\SuccessRateController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/privacy', 'pages.privacy')->name('privacy');
Route::get('/marketplace', [HomeController::class, 'search'])->name('marketplace.search');
Route::get('/companies/ranking', [RankingController::class, 'index'])->name('companies.ranking');
Route::get('/companies/success', [SuccessRateController::class, 'index'])->name('companies.success');
Route::get('/companies/{company}/success', [SuccessRateController::class, 'show'])->name('companies.success.show');

Route::get('/companies/{slug}', [MarketplaceController::class, 'showCompany'])->name('marketplace.company');
Route::get('/listings/{slug}', [MarketplaceController::class, 'showListing'])->name('marketplace.listing');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    Route::post('/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');
    Route::post('/inquiries/{inquiry}/reply', [InquiryController::class, 'reply'])->name('inquiries.reply');
    Route::patch('/inquiries/{inquiry}/close', [InquiryController::class, 'close'])->name('inquiries.close');
    Route::patch('/inquiries/{inquiry}/status', [InquiryController::class, 'updateStatus'])->name('inquiries.status');

    Route::prefix('company')->middleware('role:company')->name('company.')->group(function () {
        Route::get('/profile', [Company\CompanyProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [Company\CompanyProfileController::class, 'store'])->name('profile.store');
        Route::put('/profile', [Company\CompanyProfileController::class, 'update'])->name('profile.update');

        Route::resource('listings', Company\ListingController::class)->except(['show', 'destroy']);
        Route::patch('/listings/{listing}/toggle', [Company\ListingController::class, 'toggleActive'])->name('listings.toggle');
        Route::delete('/listings/{listing}', [Company\ListingController::class, 'destroy'])->name('listings.destroy');

        Route::get('/projects', [Company\ProjectController::class, 'index'])->name('projects.index');
        Route::post('/projects', [Company\ProjectController::class, 'store'])->name('projects.store');
        Route::delete('/projects/{project}', [Company\ProjectController::class, 'destroy'])->name('projects.destroy');

        Route::get('/inquiries', [Company\InquiryController::class, 'index'])->name('inquiries.index');
        Route::get('/inquiries/{inquiry}', [Company\InquiryController::class, 'show'])->name('inquiries.show');
    });

    Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function () {
        Route::get('/companies', [Admin\CompanyController::class, 'index'])->name('companies.index');
        Route::get('/companies/{company}', [Admin\CompanyController::class, 'show'])->name('companies.show');
        Route::patch('/companies/{company}/verify', [Admin\CompanyController::class, 'verify'])->name('companies.verify');
        Route::patch('/companies/{company}/toggle', [Admin\CompanyController::class, 'toggleActive'])->name('companies.toggle');
        Route::delete('/companies/{company}', [Admin\CompanyController::class, 'destroy'])->name('companies.destroy');

        Route::get('/listings', [Admin\ListingController::class, 'index'])->name('listings.index');
        Route::patch('/listings/{listing}/approve', [Admin\ListingController::class, 'approve'])->name('listings.approve');
        Route::delete('/listings/{listing}', [Admin\ListingController::class, 'destroy'])->name('listings.destroy');

        Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
        Route::delete('/users/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/inquiries', [Admin\InquiryController::class, 'index'])->name('inquiries.index');
    });
});