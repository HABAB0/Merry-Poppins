<?php

use App\Http\Controllers\Application\ApplicationController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Commentary\CommentaryController;
use App\Http\Controllers\Kid\KidController;
use App\Http\Controllers\News\NewsController;
use App\Http\Controllers\User\UserController;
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

    Route::get('/news', [NewsController::class, 'index'])->name('news');

    Route::get('/users', [UserController::class, 'index'])->name('users');

    Route::get('/reviews', [CommentaryController::class, 'index'])->name('reviews');

    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications');

    Route::get('/kids', [KidController::class, 'index'])->name('kids');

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

// Users

Route::post('/admin/users', [UserController::class, 'create'])->name('admin.users.store');
Route::get('/admin/users/{user}', [UserController::class, 'show'])->name('admin.users.show');
Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
Route::delete('/admin/users/{user}', [UserController::class, 'delete'])->name('admin.users.delete');

// News

Route::post('/admin/news', [NewsController::class, 'create'])->name('admin.news.store');
Route::get('/admin/news/{news}', [NewsController::class, 'show'])->name('admin.news.show');
Route::put('/admin/news/{news}', [NewsController::class, 'update'])->name('admin.news.update');
Route::delete('/admin/news/{news}', [NewsController::class, 'delete'])->name('admin.news.delete');

// Applications

Route::post('/admin/applications', [ApplicationController::class, 'create'])->name('admin.applications.store');
Route::get('/admin/applications/{application}', [ApplicationController::class, 'show'])->name('admin.applications.show');
Route::put('/admin/applications/{application}', [ApplicationController::class, 'update'])->name('admin.applications.update');
Route::delete('/admin/applications/{application}', [ApplicationController::class, 'delete'])->name('admin.applications.delete');

// Kids

Route::post('/admin/kids', [KidController::class, 'create'])->name('admin.kids.store');
Route::get('/admin/kids/{kid}', [KidController::class, 'show'])->name('admin.kids.show');
Route::put('/admin/kids/{kid}', [KidController::class, 'update'])->name('admin.kids.update');
Route::delete('/admin/kids/{kid}', [KidController::class, 'delete'])->name('admin.kids.delete');

// Commentaries

Route::post('/admin/reviews', [CommentaryController::class, 'create'])->name('admin.reviews.store');
Route::get('/admin/reviews/{commentary}', [CommentaryController::class, 'show'])->name('admin.reviews.show');
Route::put('/admin/reviews/{commentary}', [CommentaryController::class, 'update'])->name('admin.reviews.update');
Route::delete('/admin/reviews/{commentary}', [CommentaryController::class, 'delete'])->name('admin.reviews.delete');
