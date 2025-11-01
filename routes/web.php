<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/info', [TestController::class, 'session']); // set session data

Route::get('/dashboard', [TestController::class, 'dashboard']); // show dashboard
