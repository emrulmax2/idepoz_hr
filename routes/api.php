<?php

use App\Http\Controllers\Auth\MobileOtpController;
use App\Http\Controllers\Auth\MobileRegistrationController;
use App\Http\Controllers\Lookup\CountryPhoneCodeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\JobPositionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::post('/profile', [ProfileController::class, 'update']);
    Route::delete('/profile', [ProfileController::class, 'destroy']);
    // Job positions CRUD
    Route::apiResource('job-positions', JobPositionController::class);
});

Route::get('/phone-codes', CountryPhoneCodeController::class);

Route::prefix('auth')->group(function () {
    Route::post('/request-otp', [MobileOtpController::class, 'requestOtp']);
    Route::post('/verify-otp', [MobileOtpController::class, 'verifyOtp']);
    Route::post('/register/request-otp', [MobileRegistrationController::class, 'requestOtp']);
    Route::post('/register/verify-otp', [MobileRegistrationController::class, 'verifyOtp']);
    Route::middleware('auth:sanctum')->post('/logout', [MobileOtpController::class, 'logout']);
});
