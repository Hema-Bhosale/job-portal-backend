<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobSeekerProfileController;
use App\Http\Controllers\EmployerCompanyProfileController;

Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return response()->json([
            'user' => $request->user(),
        ]);
    });

    Route::middleware('role:job_seeker')->group(function () {
        Route::get('/job-seeker/dashboard', function () {
            return response()->json([
                'message' => 'Job seeker dashboard',
            ]);
        });
        Route::get('/job-seeker/profile', [
        JobSeekerProfileController::class,
        'show',
    ]);

    Route::post('/job-seeker/profile', [
        JobSeekerProfileController::class,
        'store',
    ]);

    Route::put('/job-seeker/profile', [
        JobSeekerProfileController::class,
        'update',
    ]);
    });

   Route::middleware('role:employer')->group(function () {
    Route::get('/employer/dashboard', function () {
        return response()->json([
            'message' => 'Employer dashboard',
        ]);
    });

    // Employer company profile management
    Route::get('/employer/company-profile', [
        EmployerCompanyProfileController::class,
        'show',
    ]);

    Route::post('/employer/company-profile', [
        EmployerCompanyProfileController::class,
        'store',
    ]);

    Route::put('/employer/company-profile', [
        EmployerCompanyProfileController::class,
        'update',
    ]);
});

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', function () {
            return response()->json([
                'message' => 'Admin dashboard',
            ]);
        });
    });
});