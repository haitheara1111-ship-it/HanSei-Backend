<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Leave;

class LeaveController extends Controller{

    public function index(){
        return Leave::all();
    } 
    public function show(){

        $leaves = Leave::all();
        return $leaves;
    }
}
