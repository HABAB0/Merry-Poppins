<?php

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


// Auth

Route::post('/login', [\App\Http\Controllers\Auth\AuthController::class, 'login']);
