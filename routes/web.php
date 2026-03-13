<?php

use App\Http\Controllers\authController;
use App\Http\Controllers\visitorController;
use App\Http\Controllers\supplyController;
use App\Http\Controllers\contraktorController;

use App\Http\Controllers\WaitingController;
use Illuminate\Support\Facades\Route;
use SimpleSoftwareIO\QrCode\Facades\QrCode;




Route::get('/', [visitorController::class, 'index'])->name('welcome');

// form visitor
Route::get('/visitor/form/', [visitorController::class, 'form'])->name('form.form-visitor');
Route::post('/visitor/form/visitor', [visitorController::class, 'store'])->name('form.store-visitor');
Route::get('/visitor/wait', [WaitingController::class, 'index'])->name('form.waiting');

// form kontraktor
Route::get('/visitor/form/contraktor', [contraktorController::class, 'formContraktor'])->name('form.form-contraktor');
Route::post('/visitor/form/contraktor', [contraktorController::class, 'store'])->name('form.store-contraktor');
