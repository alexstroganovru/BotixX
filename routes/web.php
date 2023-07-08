<?php

use App\Http\Controllers\DevController;
use Illuminate\Support\Facades\Route;

Route::get('/', static fn () => 'Welcome to test.'.config('app.name'));

Route::get('dev', DevController::class);
