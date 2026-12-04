<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;


// Home Page
Route::get('/', function () {
    return view('welcome');
})->name('home');


// Guest Routes (Login and Registration)
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});


// Protected Routes (Only Logged-in Users)
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Course Search Route
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Course Routes
    Route::resource('courses', CourseController::class);

    // Student Data Route (Workshop 5)
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Student Routes
    Route::resource('students', StudentController::class);

});