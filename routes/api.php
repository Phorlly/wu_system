<?php



use App\Http\Controllers\Api\CampusController;
use Illuminate\Support\Facades\Route;

// Route::name('api.')->group(function () {
//     Route::apiResource('rooms', \App\Http\Controllers\Api\RoomController::class);
// });

 Route::apiResource('campuses', CampusController::class);

Route::name('api.')->group(function () {
    Route::apiResource('roomsmgt', \App\Http\Controllers\Api\RoomMGTApiController::class);
});

Route::name('api.')->group(function () {
    Route::apiResource('sales', \App\Http\Controllers\Api\SaleMgtApiController::class);
});

Route::name('api.')->group(function () {
    Route::apiResource('taxmgt', \App\Http\Controllers\Api\TaxMgtApiController::class);
});
Route::name('api.')->group(function () {
    Route::apiResource('dashboard', \App\Http\Controllers\Api\DashboardApiController::class);
});
