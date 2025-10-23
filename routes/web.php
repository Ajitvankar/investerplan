<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('about', function () {
    return Inertia::render('About');
})->name('about');

Route::get('contact', function () {
    return Inertia::render('Contact');
})->name('contact');

Route::get('plan', function () {
    return Inertia::render('Plan');
})->name('plan');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/levels', function () {
    return Inertia::render('levels/index');
});
Route::get('/investment', function () {
    return Inertia::render('investment/index');
});
Route::get('/transaction', function () {
    return Inertia::render('transaction/index');
});
Route::get('/withdrawal', function () {
    return Inertia::render('withdrawal/index');
});
Route::get('/locking-period', function () {
    return Inertia::render('lockingPeriod/index');
});
Route::get('/crypto-wallet', function () {
    return Inertia::render('cryptoWallet/index');
});
Route::get('/users', function () {
    return Inertia::render('users/index');
});
Route::get('/level-user', function () {
    return Inertia::render('levelUser/index');
});
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
