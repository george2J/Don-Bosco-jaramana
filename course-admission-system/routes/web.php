<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicationController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/courses/{course:slug}/apply', [ApplicationController::class, 'create'])
    ->name('courses.apply');

Route::post('/courses/{course:slug}/apply', [ApplicationController::class, 'store'])
    ->name('courses.apply.store');
