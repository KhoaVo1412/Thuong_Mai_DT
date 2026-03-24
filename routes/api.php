<?php

use App\Http\Controllers\Api\DataHumanController;
use App\Http\Controllers\Api\HanetCheckVehicelController;
use App\Http\Controllers\Api\HumanCheckinController;
use App\Http\Controllers\Api\ListDeviceController;
use App\Http\Controllers\Api\RoomApiController as ApiRoomApiController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\VehicleCheckinController;
use App\Http\Controllers\HumanResourcesController;
use App\Http\Controllers\RoomApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout']);

Route::post('/test', [HumanResourcesController::class, 'test']);
Route::get('/all-data-human', [DataHumanController::class, 'index']);

Route::get('/all-checkin-vehicle', [VehicleCheckinController::class, 'index']);
Route::get('/list-vehicle-device', [VehicleCheckinController::class, 'list_vehicle_device']);

Route::get('/all-checkin-human', [HumanCheckinController::class, 'index']);
Route::get('/all-checkin-human_vehicel-count', [HumanCheckinController::class, 'index_count']);

Route::get('/checkin-details/{macn}', [DataHumanController::class, 'checkinDetails']);
Route::get('/detail-data-human/{macn}', [DataHumanController::class, 'show']);
Route::post('/save-human', [DataHumanController::class, 'save_human']);
Route::post('/update-human/{id}', [DataHumanController::class, 'update_human']);
// Route::post('/update-human1/{id}', [DataHumanController::class, 'update_human1']);
Route::post('/delete-human/{id}', [DataHumanController::class, 'delete_human']);
Route::post('/delete-human', [DataHumanController::class, 'delete_hanet']);
Route::get('/active-hanet/{id}/{departmentID}', [DataHumanController::class, 'active_hanet']);

Route::get('/list-device-human', [ListDeviceController::class, 'list_dv']);
Route::get('/list-department', [ListDeviceController::class, 'list_department']);
Route::get('/list-farm', [ListDeviceController::class, 'list_farm']);
Route::get('/list-duty', [ListDeviceController::class, 'list_duty']);
Route::post('/get-personID/{aliasID}', [ListDeviceController::class, 'get_per']);

Route::post('/hanet', [HanetCheckVehicelController::class, 'hanet']);

Route::get('/rooms', [ApiRoomApiController::class, 'index']);
Route::get('/details-rooms/{so_phong}', [ApiRoomApiController::class, 'details_room']);
Route::get('/search-rooms', [ApiRoomApiController::class, 'searchRooms']);
