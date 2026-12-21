<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/books');
});

// ここはログインしていなくても開ける
Route::get('/books', [BookController::class, 'index']);
Route::get('/books/{book}', [BookController::class, 'show']);
Route::get('/on-loan', [BookController::class, 'onLoan']);
Route::get('/genres', [GenreController::class, 'index']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
// auth ミドルウェアは、ログインしていない人を名前が login のルートに飛ばす
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// ここから下は、ログインしていないと /login に飛ぶ
Route::middleware('auth')->group(function () {
    Route::get('/loans', [LoanController::class, 'index']);
    Route::post('/loans', [LoanController::class, 'store']);
    Route::put('/loans/{loan}/extend', [LoanController::class, 'extend']);
    Route::put('/loans/{loan}/return', [LoanController::class, 'returnBook']);
});
