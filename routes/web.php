<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\BookingController;

/*
|--------------------------------------------------------------------------|
| PUBLIC ROUTES
|--------------------------------------------------------------------------|
*/

Route::get('/', function () {
    return redirect()->route('user.login');
});

/*
|--------------------------------------------------------------------------|
| USER AUTH ROUTES
|--------------------------------------------------------------------------|
*/

// User login page
Route::get('/login', function () {
    return view('user.login');
})->name('user.login');

// User login submit
Route::post('/login', [UserController::class, 'login'])
    ->name('user.login.submit');

// ================== USER REGISTER ROUTES (ADDED) ==================

// User register page
Route::get('/register', function () {
    return view('user.register');
})->name('user.register');

// User register submit
Route::post('/register', [UserController::class, 'register'])
    ->name('user.register.submit');

/*
|--------------------------------------------------------------------------|
| ADMIN AUTH ROUTES
|--------------------------------------------------------------------------|
*/

Route::prefix('admin')->group(function () {

    // Admin login page
    Route::get('/login', function () {
        return view('admin.login');
    })->name('admin.login');

    // Admin login submit
    Route::post('/login', [AdminController::class, 'login'])
        ->name('admin.login.submit');

    // Admin protected routes
    Route::middleware('auth:admin')->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('admin.dashboard');

        // Events (Admin)
        Route::get('/events/create', [EventController::class, 'create'])
            ->name('admin.events.create');

        Route::post('/events', [EventController::class, 'store'])
            ->name('admin.events.store');

        Route::get('/events/{event}/edit', [EventController::class, 'edit'])
            ->name('admin.events.edit');

        Route::put('/events/{event}', [EventController::class, 'update'])
            ->name('admin.events.update');

        Route::delete('/events/{event}', [EventController::class, 'destroy'])
            ->name('admin.events.delete');

        // Admin logout
        Route::post('/logout', [AdminController::class, 'logout'])
            ->name('admin.logout');
    });
});

/*
|--------------------------------------------------------------------------|
| USER PROTECTED ROUTES
|--------------------------------------------------------------------------|
*/

Route::middleware('auth:web')->group(function () {

    Route::get('/dashboard', [UserController::class, 'dashboard'])
        ->name('user.dashboard');

    Route::post('/book/{event}', [BookingController::class, 'store'])
        ->name('user.book');

    Route::post('/logout', [UserController::class, 'logout'])
        ->name('user.logout');
});
