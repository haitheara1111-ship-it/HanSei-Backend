<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Attendance;

class AttendanceController extends Controller
{
    public function index(){
        return Attendance::all();
    } 
    public function show(){
        $attendances = Attendance::all();
        return $attendances;
    }
    
}
    