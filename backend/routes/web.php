<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Pages

Route::get('/', function () {
    return Inertia::render('home/HomePage');
})->name('home');

Route::get('/about', function () {
    return Inertia::render('aboutUs/AboutUsPage');
})->name('about');

Route::get('/news', function () {
    return Inertia::render('news/NewsPage');
})->name('news');

Route::get('/reviews', function () {
    return Inertia::render('reviews/ReviewsPage');
})->name('reviews');

Route::get('/services', function () {
    return Inertia::render('services/ServicesPage');
})->name('services');

Route::get('/login', function () {
    return Inertia::render('auth/AuthPage');
})->name('login');

// Admin

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return Inertia::render('admin/DashboardPage');
    })->name('dashboard');

    Route::get('/news', function () {
        return Inertia::render('admin/NewsPage');
    })->name('news');

    Route::get('/users', function () {
        return Inertia::render('admin/UsersPage');
    })->name('users');

    Route::get('/reviews', function () {
        return Inertia::render('admin/ReviewsPage');
    })->name('reviews');

    Route::get('/applications', function () {
        return Inertia::render('admin/ApplicationsPage');
    })->name('applications');

    Route::get('/kids', function () {
        return Inertia::render('admin/KidsPage');
    })->name('kids');

    Route::get('/groups', function () {
        return Inertia::render('admin/GroupsPage');
    })->name('groups');

    Route::get('/lessons', function () {
        return Inertia::render('admin/LessonsPage');
    })->name('lessons');

    Route::get('/pricing', function () {
        return Inertia::render('admin/PricingPage');
    })->name('pricing');

    Route::get('/staff', function () {
        return Inertia::render('admin/StaffPage');
    })->name('staff');

    Route::get('/settings', function () {
        return Inertia::render('admin/SettingsPage');
    })->name('settings');
});

// Auth

Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout']);
