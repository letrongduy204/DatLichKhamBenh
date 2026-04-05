<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SpecialtyController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\WorkScheduleController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\MedicalResultController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\PatientController;

Route::group(['prefix' => 'auth'], function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register/patient', [AuthController::class, 'registerPatient']);
    Route::get('verify-email', [AuthController::class, 'verifyEmail']);
    Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('reset-password', [AuthController::class, 'resetPassword']);

    // Authenticated routes
    Route::group(['middleware' => 'auth:api'], function () {
        Route::post('register/doctor', [AuthController::class, 'registerDoctor']); // Requires admin check inside
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me', [AuthController::class, 'me']);
    });
});

// Publicly accessible routes for Home page
Route::get('specialties', [SpecialtyController::class, 'index']);
Route::get('schedules/available', [WorkScheduleController::class, 'availableTimeslots']);
Route::get('doctors', [DoctorController::class, 'index']); // Useful for booking context

Route::group(['middleware' => 'auth:api'], function () {
    // Profile
    Route::get('profile', [ProfileController::class, 'getProfile']);
    Route::post('profile', [ProfileController::class, 'updateProfile']);

    // Specialties (write operations)
    Route::post('specialties', [SpecialtyController::class, 'store']);
    Route::get('specialties/{id}', [SpecialtyController::class, 'show']);
    Route::put('specialties/{id}', [SpecialtyController::class, 'update']);
    Route::delete('specialties/{id}', [SpecialtyController::class, 'destroy']);

    // Doctors
    Route::get('doctors/{id}', [DoctorController::class, 'show']);
    Route::put('doctors/{id}/info', [DoctorController::class, 'updateInfo']);
    Route::put('doctors/{id}/status', [DoctorController::class, 'updateStatus']);
    Route::put('doctors/{id}/assign', [DoctorController::class, 'updateAssignment']);
    Route::post('doctors/{id}/avatar', [DoctorController::class, 'uploadAvatar']);

    // Work Schedules
    Route::get('schedules', [WorkScheduleController::class, 'index']);
    Route::post('schedules', [WorkScheduleController::class, 'store']);
    Route::delete('schedules/{id}', [WorkScheduleController::class, 'destroy']);

    // Appointments
    Route::get('appointments', [AppointmentController::class, 'index']);
    Route::post('appointments', [AppointmentController::class, 'store']);
    Route::post('appointments/walkin', [AppointmentController::class, 'storeWalkIn']);
    Route::post('appointments/by-doctor', [AppointmentController::class, 'storeByDoctor']);
    Route::put('appointments/{id}/status', [AppointmentController::class, 'updateStatus']);

    // Medical Results
    Route::get('results', [MedicalResultController::class, 'index']);
    Route::post('results', [MedicalResultController::class, 'store']);
    Route::put('results/{id}/grant-access', [MedicalResultController::class, 'grantAccess']);

    // Admin Dashboard
    Route::get('admin/dashboard', [AdminDashboardController::class, 'getDashboardData']);

    // Patients
    Route::get('patients/search', [PatientController::class, 'search']);
    Route::get('patients/{id}', [PatientController::class, 'show']);
    Route::put('patients/{id}', [PatientController::class, 'update']);
});
