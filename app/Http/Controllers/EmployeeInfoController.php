<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeInfo;
class EmployeeInfoController extends Controller
{
    public function index(){
        return EmployeeInfo::all();
    } 
    public function show(){

        $employeeinfos = EmployeeInfo::all();
        return $employeeinfos;
    }
}
