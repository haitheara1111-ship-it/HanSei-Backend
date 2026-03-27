<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeInfoController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\RosterController;
use App\Http\Controllers\UserController;




Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/attendances',[AttendanceController::class, 'index'], function () {
       return "attdancee";
});

Route::get('/attendances/show', [AttendanceController::class, 'show']);

Route::get('/rosters',[DepartmentController::class, 'index'], function () {
       return "attendanm";
});
Route::get('/employees',[EmployeeController::class, 'index'], function () {
       return "atceem";
});
Route::get('/positions',[EmployeeInfoController::class, 'index'], function () {
       return "tendanceem";
});
Route::get('/categories',[LeaveController::class, 'index'], function () {
       return "attendanceem";
});
Route::get('/employee_infos',[RosterController::class, 'index'], function () {
       return "attendanceem";
});
Route::get('/leaves',[UserController::class, 'index'], function () {
       return "attendanceem";
});


