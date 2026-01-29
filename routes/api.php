<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\API\RegisterController;
use App\Http\Controllers\API\EmployeeController;
use App\Http\Controllers\API\LocationController;
use App\Http\Controllers\API\PaymentMethodController;
use App\Http\Controllers\API\RateController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('register', [RegisterController::class, 'register']);
Route::post('login', [RegisterController::class, 'login']);

Route::middleware('auth:api')->group( function () {
    Route::get('employees/list', [EmployeeController::class, 'list']);
    Route::resource('employees', EmployeeController::class);
    // Route::resource('employees/{id}', EmployeeController::class);
    // Route::get('employees/list', EmployeeController::class, 'index');
    Route::resource('locations', LocationController::class);
    Route::resource('payment_methods', PaymentMethodController::class);
    Route::resource('rates', RateController::class);
});