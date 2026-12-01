<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;

//Home Page
Route::get('/', [TestController::class, 'index'])
    ->name('index');

//About Page    
Route::get('/about', [TestController::class, 'About'])
    ->name('About');

//Contact Page
Route::get('/contact', [TestController::class, 'Contact'])
    ->name('Contact');

//Login Page    
Route::get('/login', [TestController::class, 'Login'])
    ->name('Login');
