<?php

use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| QuickSmart Tuition Management System Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (Auth::check()) {
        return Auth::user()->isStaff()
            ? redirect()->route('home')
            : redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Authentication (guest)
Route::middleware('guest')->group(function () {
    Route::get('/signup', [LoginController::class, 'signup'])->name('signup');
    Route::post('/signup', [LoginController::class, 'signupStore'])->name('signup.store');
    Route::get('/login', [LoginController::class, 'login'])->name('login');
    Route::post('/login', [LoginController::class, 'loginStore'])->name('login.store');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Staff routes
Route::middleware(['auth', 'staff'])->group(function () {
    Route::get('/home', function () {
        $studentCount = \App\Models\Student::count();
        $feedbackCount = \App\Models\Feedback::count();

        return view('home', compact('studentCount', 'feedbackCount'));
    })->name('home');

    Route::get('/students/search', [StudentController::class, 'search'])->name('students.search');
    Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::get('/students/{id}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('/students/{id}', [StudentController::class, 'destroy'])->name('students.destroy');
    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');

    Route::get('/reviewfeedback', [FeedbackController::class, 'review'])->name('feedback.review');
    Route::delete('/feedback/{id}', [FeedbackController::class, 'destroy'])->name('feedback.destroy');
});

// Student routes
Route::middleware(['auth', 'student'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
});
