<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PollController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'loginPost']);
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/dashboard', [AuthController::class, 'dashboard']);

Route::get('/polls', [PollController::class, 'index']);
Route::get('/poll/{id}', [PollController::class, 'viewPoll']);
Route::post('/vote', [PollController::class, 'vote']);
Route::get('/poll-results/{id}', [PollController::class, 'results']);