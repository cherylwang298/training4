<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookController;

// Route::get('/', function () {
//     return view('user.home');
// });

Route::get('/login', function(){return view('user.login');})->name('open.login');

Route::post('/login', [AuthController::class, 'login'])->name('user.login');

Route::get('/admin', function(){return view('admin.login');})->name('open.admin.login');

Route::post('/admin', [AuthController::class, 'login'])->name('admin.login');


Route::middleware('user.auth')->group(function () {

    // Route::get('/books', [BookController::class, 'index']);

    Route::get('/profile', function () {

        return view('user.profile');

    });


    Route::get('/books', [BookController::class, 'index'])->name('books');

 
    Route::get('/home', function () {

        return view('user.home');

    })->name('home');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

Route::prefix('admin')->middleware('admin')->group(function () {

    // Route::get('/dashboard', [AdminController::class, 'openDashboard'])->name('admin.dashboard');

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/books', [AdminController::class, 'books'])->name('admin.books');
    Route::get('/add-books', function(){
        return view('admin.add-book');  
    })->name('admin.add-books');
    
    Route::post('/add-books', [BookController::class, 'addBook'])->name('admin.add.book');

    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    });