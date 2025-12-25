<?php

use App\Http\Controllers\FormController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [FormController::class, 'login']);
Route::post('/login', [FormController::class, 'doLogin']);
