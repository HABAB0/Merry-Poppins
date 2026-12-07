<?php

use App\Http\Controllers\Application\ApplicationController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Commentary\CommentaryController;
use App\Http\Controllers\Group\GroupController;
use App\Http\Controllers\Kid\KidController;
use App\Http\Controllers\News\NewsController as AdminNewsController;
use App\Http\Controllers\Site\AboutController as SiteAboutController;
use App\Http\Controllers\Site\ApplicationsController as SiteApplicationsController;
use App\Http\Controllers\Site\HomeController as SiteHomeController;
use App\Http\Controllers\Site\NewsController as SiteNewsController;
use App\Http\Controllers\Site\ReviewsController as SiteReviewsController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Worker\WorkerController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Pages

Route::get('/', [SiteHomeController::class, 'index'])->name('home');

Route::get('/about', [SiteAboutController::class, 'index'])->name('about');

Route::get('/news', [SiteNewsController::class, 'index'])->name('news');

Route::get('/reviews', [SiteReviewsController::class, 'index'])->name('reviews');
Route::post('/reviews', [SiteReviewsController::class, 'store'])->middleware('auth')->name('reviews.store');

Route::post('/applications', [SiteApplicationsController::class, 'store'])->name('applications.store');

Route::get('/services', function () {
    return Inertia::render('services/ServicesPage');
})->name('services');

Route::get('/login', function () {
    return Inertia::render('auth/AuthPage');
})->name('login');

// Auth

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::get('/logout', [AuthController::class, 'logout']);

// Admin

Route::prefix('admin')->name('admin.')->middleware(['auth', 'userIsAdmin'])->group(function () {
    Route::get('/', function () {
        return Inertia::render('admin/DashboardPage');
    })->name('dashboard');

    Route::get('/news', [AdminNewsController::class, 'index'])->name('news');
    Route::post('/news', [AdminNewsController::class, 'create'])->name('news.store');
    Route::get('/news/{news}', [AdminNewsController::class, 'show'])->name('news.show');
    Route::put('/news/{news}', [AdminNewsController::class, 'update'])->name('news.update');
    Route::delete('/news/{news}', [AdminNewsController::class, 'delete'])->name('news.delete');

    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::post('/users', [UserController::class, 'create'])->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'delete'])->name('users.delete');

    Route::get('/reviews', [CommentaryController::class, 'index'])->name('reviews');
    Route::post('/reviews', [CommentaryController::class, 'create'])->name('reviews.store');
    Route::get('/reviews/{commentary}', [CommentaryController::class, 'show'])->name('reviews.show');
    Route::put('/reviews/{commentary}', [CommentaryController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{commentary}', [CommentaryController::class, 'delete'])->name('reviews.delete');

    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications');
    Route::post('/applications', [ApplicationController::class, 'create'])->name('applications.store');
    Route::get('/applications/{application}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::put('/applications/{application}', [ApplicationController::class, 'update'])->name('applications.update');
    Route::delete('/applications/{application}', [ApplicationController::class, 'delete'])->name('applications.delete');

    Route::get('/kids', [KidController::class, 'index'])->name('kids');
    Route::post('/kids', [KidController::class, 'create'])->name('kids.store');
    Route::get('/kids/{kid}', [KidController::class, 'show'])->name('kids.show');
    Route::put('/kids/{kid}', [KidController::class, 'update'])->name('kids.update');
    Route::delete('/kids/{kid}', [KidController::class, 'delete'])->name('kids.delete');

    Route::get('/groups', [GroupController::class, 'index'])->name('groups');
    Route::post('/groups', [GroupController::class, 'create'])->name('groups.store');
    Route::get('/groups/{group}', [GroupController::class, 'show'])->name('groups.show');
    Route::put('/groups/{group}', [GroupController::class, 'update'])->name('groups.update');
    Route::delete('/groups/{group}', [GroupController::class, 'delete'])->name('groups.delete');

    Route::get('/lessons', function () {
        return Inertia::render('admin/LessonsPage');
    })->name('lessons');

    Route::get('/pricing', function () {
        return Inertia::render('admin/PricingPage');
    })->name('pricing');

    Route::get('/staff', [WorkerController::class, 'index'])->name('staff');
    Route::post('/staff', [WorkerController::class, 'create'])->name('staff.store');
    Route::get('/staff/{worker}', [WorkerController::class, 'show'])->name('staff.show');
    Route::put('/staff/{worker}', [WorkerController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{worker}', [WorkerController::class, 'delete'])->name('staff.delete');

    Route::get('/settings', function () {
        return Inertia::render('admin/SettingsPage');
    })->name('settings');
});
