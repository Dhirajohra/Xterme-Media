<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\FormOneController;
use App\Http\Controllers\FormTwoController;
use App\Http\Controllers\FormThreeController;
use App\Http\Controllers\FormFourController;
use App\Http\Controllers\FormFiveController;
use App\Http\Controllers\Api\AllFormsController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [UserController::class, 'profile']);

    /*
    |--------------------------------------------------------------------------
    | ADMIN ROUTES
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->group(function () {

        // Users
        Route::post('/users', [UserController::class, 'store']);
        Route::get('/users', [UserController::class, 'index']);
        Route::get('/dashboard/batches', [BatchController::class, 'dashboard']);


        // Batches & Panels
        Route::post('/batches', [BatchController::class, 'store']);
        Route::post('/panels', [PanelController::class, 'store']);
        Route::post('/panels/{panel}/re-receive', [PanelController::class, 'reReceive']);


        // Tasks
        Route::get('/tasks', [TaskController::class, 'index']);
        Route::post('/tasks/{task}/reject', [TaskController::class, 'reject']);
        Route::post('/tasks/assign', [TaskController::class, 'assign']);
        Route::post('/tasks/{task}/approve', [TaskController::class, 'approve']);

        // REPORTS (ADMIN ONLY)
        Route::get('/reports/form-ones',   [FormOneController::class, 'index']);
        Route::get('/reports/form-twos',   [FormTwoController::class, 'index']);
        Route::get('/reports/form-threes', [FormThreeController::class, 'index']);
        Route::get('/reports/form-fours',  [FormFourController::class, 'index']);
        Route::get('/reports/form-fives',  [FormFiveController::class, 'index']);

        // ALL FORMS IN ONE API (REPORT)
        Route::get('/reports/all-forms', [AllFormsController::class, 'index']);
    });

    /*
    |--------------------------------------------------------------------------
    | ADMIN + TECH ROUTES
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:tech,admin')->group(function () {

        // Tasks
        Route::post('/tasks/{task}/submit', [TaskController::class, 'submit']);
        // Get all the forms of a task
        Route::get('/tasks/{task}/forms', [TaskController::class, 'allForms']);




        // FORM ONE
        Route::get('/tasks/{task}/form-one',  [FormOneController::class, 'show']);
        Route::post('/tasks/{task}/form-one', [FormOneController::class, 'storeOrUpdate']);

        // FORM TWO
        Route::get('/tasks/{task}/form-two',  [FormTwoController::class, 'show']);
        Route::post('/tasks/{task}/form-two', [FormTwoController::class, 'storeOrUpdate']);

        // FORM THREE
        Route::get('/tasks/{task}/form-three',  [FormThreeController::class, 'show']);
        Route::post('/tasks/{task}/form-three', [FormThreeController::class, 'storeOrUpdate']);

        // FORM FOUR
        Route::get('/tasks/{task}/form-four',  [FormFourController::class, 'show']);
        Route::post('/tasks/{task}/form-four', [FormFourController::class, 'storeOrUpdate']);

        // FORM FIVE
        Route::get('/tasks/{task}/form-five',  [FormFiveController::class, 'show']);
        Route::post('/tasks/{task}/form-five', [FormFiveController::class, 'storeOrUpdate']);
    });
});
