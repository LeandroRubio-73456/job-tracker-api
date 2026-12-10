<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register'])
    ->middleware('throttle:10,1')
    ->name('register');

Route::post('login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login');

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('me', fn (Request $request): UserResource => new UserResource($request->user()))
        ->name('me');

    Route::post('logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::apiResource('job-applications', JobApplicationController::class);
});
