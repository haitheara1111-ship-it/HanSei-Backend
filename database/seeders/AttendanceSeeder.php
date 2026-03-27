<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class AttendanceSeeder extends Seeder
{

    public function run(): void
    {
    
       DB::table('attendances') -> insert([
             ['employee_id' => 1, 'date' => '2026-03-27','check_in'=> '08:50:00','check_out'=>'16:47:09','status'=> 'present', 'created_at' => now(), 'updated_at'=> now()],
             ['employee_id' => 2, 'date' => '2026-03-27','check_in'=> '08:50:00','check_out'=>'16:47:09','status'=> 'present', 'created_at' => now(), 'updated_at'=> now()],
             ['employee_id' => 3, 'date' => '2026-03-27','check_in'=> '08:50:00','check_out'=>'16:47:09','status'=> 'present', 'created_at' => now(), 'updated_at'=> now()],
             ['employee_id' => 4, 'date' => '2026-03-27','check_in'=> '08:50:00','check_out'=>'16:47:09','status'=> 'present', 'created_at' => now(), 'updated_at'=> now()],
    
        ]);
  
    }
}
