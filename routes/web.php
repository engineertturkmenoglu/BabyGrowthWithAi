<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::view('/', 'welcome')->name('home');
Route::view('pricing', 'pages.pricing')->name('pricing');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // Support Center
    Route::view('support', 'pages.support')->name('support.index');

    // Baby Management
    Route::view('babies', 'pages.babies')->name('babies.index');

    // Sleep Records
    Route::view('sleep', 'pages.sleep')->name('sleep.index');

    // AI Coach
    Route::view('ai-coach', 'pages.ai-coach')->name('ai-coach.index');

    // White Noise
    Route::view('white-noise', 'pages.white-noise')->name('white-noise.index');

    // Sleep Guide
    Route::view('sleep-guide', 'pages.sleep-guide')->name('sleep-guide.index');

    // Daily Plan
    Route::view('daily-plan', 'pages.daily-plan')->name('daily-plan');

    // Development Timeline
    Route::view('development', 'pages.development')->name('development.index');

    // Feeding Tracker
    Route::view('feeding', 'pages.feeding')->name('feeding.index');

    // Diaper Tracker
    Route::view('diaper', 'pages.diaper')->name('diaper.index');

    // Growth Tracker
    Route::view('growth', 'pages.growth')->name('growth.index');

    // Health Records
    Route::view('health', 'pages.health')->name('health.index');

    // Analytics
    Route::view('analytics', 'pages.analytics')->name('analytics.index');

    // AI Insights
    Route::view('insights', 'pages.insights')->name('insights.index');

    // Teething Tracker
    Route::view('teething', 'pages.teething')->name('teething.index');

    // Notification Settings
    Route::view('notifications', 'pages.notifications')->name('notifications.index');

    // App Guide / module overview
    Route::view('guide', 'pages.guide')->name('guide.index');

    // Profile (from Breeze)
    Route::view('profile', 'profile')->name('profile');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/', 'pages.admin.dashboard')->name('dashboard');
    Route::view('support', 'pages.admin.support')->name('support.index');
    Route::view('users', 'pages.admin.users')->name('users.index');
    Route::view('templates', 'pages.admin.templates')->name('templates.index');
});

require __DIR__.'/auth.php';
