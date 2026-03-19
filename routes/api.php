<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\FarmCategoryController;
use App\Http\Controllers\API\UserRoleController;
use App\Http\Controllers\API\SensorTypeController;
use App\Http\Controllers\API\UserController;
use App\Http\Controllers\API\FarmController;
use App\Http\Controllers\API\IotDeviceController;
use App\Http\Controllers\API\AutoRuleController;
use App\Http\Controllers\API\ActuatorCommandController;
use App\Http\Controllers\API\SensorDataController;
use App\Http\Controllers\API\UserFarmController;
use App\Http\Controllers\API\MQTTController;

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});


Route::middleware('jwt.auth')->group(function () {
    Route::apiResource('farm-categories', FarmCategoryController::class);
    Route::apiResource('user-roles', UserRoleController::class);
    Route::apiResource('sensor-types', SensorTypeController::class);
    Route::apiResource('users', UserController::class);
    Route::apiResource('farms', FarmController::class);
    Route::apiResource('iot-devices', IotDeviceController::class);
    Route::apiResource('auto-rules', AutoRuleController::class);
    Route::apiResource('actuator-commands', ActuatorCommandController::class);
    Route::apiResource('sensor-data', SensorDataController::class);
    Route::apiResource('user-farms', UserFarmController::class);
    
    // MQTT Routes
    Route::prefix('mqtt')->group(function () {
        Route::post('publish', [MQTTController::class, 'publish']);
    });
})->middleware('api');

