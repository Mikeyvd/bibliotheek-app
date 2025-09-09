<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReviewController;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::get('/Books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/create', [BookController::class, 'create']);
Route::post('/books/store', [BookController::class, 'store'])->name('books.store');;
Route::delete('/books/delete/{id}', [BookController::class, 'destroy'])->name('books.destroy');
Route::get('/books/edit/{id}', [BookController::class, 'edit'])->name('books.edit');
Route::put('/books/update/{id}', [BookController::class, 'update'])->name('books.update');
Route::get('/books/show/{id}', [BookController::class, 'show'])->name('books.show');
Route::get('/books/{genre}', [BookController::class, 'getByGenre']);



Route::post('/books/{book}/borrow', [LoanController::class, 'borrow'])->name('books.borrow');
Route::delete('/loans/{loan}', [LoanController::class, 'return'])->name('loans.return');


Route::post('/books/{book}/reserve', [LoanController::class, 'reserve'])->name('books.reserve');


Route::get('/profile', [UserController::class, 'showProfile'])->name('profile');
Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
Route::put('/users/update/{id}', [UserController::class, 'update']);

Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
Route::get('/admin/users/{user}/edit', [AdminController::class, 'edit'])->name('admin.edit');
Route::delete('/admin/users/{user}', [AdminController::class, 'destroy'])->name('admin.users.destroy');
Route::put('/admin/users/{id}', [AdminController::class, 'update'])->name('admin.update');


Route::get('/books/{book}/reviews/create', [ReviewController::class, 'create'])->name('reviews.create');

Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');