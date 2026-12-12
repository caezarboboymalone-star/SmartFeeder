<?php

use App\Http\Controllers\Api\FeedingCommandController;
use App\Http\Controllers\FeedingController;
use App\Http\Controllers\MachineController;
use App\Http\Controllers\SensorController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Manual Feeding Command
|--------------------------------------------------------------------------
| Website FEED NOW button creates one manual command.
*/
Route::post(
    'feeding-commands/manual',
    [FeedingCommandController::class, 'manual']
);

/*
|--------------------------------------------------------------------------
| ESP32 Feeding Command Communication
|--------------------------------------------------------------------------
| ESP32 checks for pending commands and reports completion.
*/
Route::get(
    'feeding-commands/next',
    [FeedingCommandController::class, 'next']
);

Route::post(
    'feeding-commands/{feedingCommand}/complete',
    [FeedingCommandController::class, 'complete']
);

/*
|--------------------------------------------------------------------------
| Feeding Records
|--------------------------------------------------------------------------
*/
Route::get(
    'feeding-records',
    [FeedingController::class, 'index']
);

Route::post(
    'feeding-records',
    [FeedingController::class, 'store']
);

Route::get(
    'feeding-records/{feedingRecord}',
    [FeedingController::class, 'show']
);

/*
|--------------------------------------------------------------------------
| Sensor Monitoring
|--------------------------------------------------------------------------
*/
Route::get(
    'sensor-readings',
    [SensorController::class, 'index']
);

Route::post(
    'sensor-readings',
    [SensorController::class, 'store']
);

Route::get(
    'sensor-readings/latest',
    [SensorController::class, 'latest']
);

/*
|--------------------------------------------------------------------------
| Machine Monitoring
|--------------------------------------------------------------------------
*/
Route::get(
    'machine-status',
    [MachineController::class, 'index']
);

Route::post(
    'machine-status',
    [MachineController::class, 'updateStatus']
);

Route::get(
    'machine-status/latest',
    [MachineController::class, 'latest']
);
