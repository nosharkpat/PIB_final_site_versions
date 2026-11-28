<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LabController;

// Hub & Authentication Module (replaces index.php)
Route::get('/', [LabController::class, 'index'])->name('hub');
Route::post('/login', [LabController::class, 'login'])->name('login');

// Product Search Module (replaces search.php)
Route::get('/search', [LabController::class, 'search'])->name('search');

// User Directory Module (replaces users_list.php)
Route::get('/users', [LabController::class, 'usersList'])->name('users.list');

// Account Status Check Module (replaces check_status.php)
Route::get('/status', [LabController::class, 'checkStatus'])->name('status.check');

// Profile Update Module (replaces profile_update.php)
Route::get('/profile', [LabController::class, 'profileForm'])->name('profile.form');
Route::post('/profile', [LabController::class, 'profileUpdate'])->name('profile.update');

// Second-Order Storage & Retrieval Module (replaces second_order.php)
Route::get('/second-order', [LabController::class, 'secondOrder'])->name('second.order');
Route::post('/second-order', [LabController::class, 'storeNote'])->name('second.store');
