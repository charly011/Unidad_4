<?php

use App\Http\Controllers\SensorController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Sensor;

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

Route::get('/sensores', function () {
    $data = Sensor::orderBy('created_at', 'desc')->take(20)->get();
    return response()->json($data);
});
Route::get('/sensores',[SensorController::class,'index']);
Route::post('/sensores',[SensorController::class,'store']);
