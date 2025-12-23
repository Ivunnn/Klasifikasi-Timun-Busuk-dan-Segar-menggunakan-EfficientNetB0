<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CucumberController;

Route::get('/', [CucumberController::class, 'index'])->name('home');
Route::post('/classify', [CucumberController::class, 'classify'])->name('classify');

