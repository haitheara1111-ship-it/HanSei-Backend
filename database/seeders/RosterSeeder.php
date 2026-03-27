<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RosterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('rosters') -> insert([
             ['shift' => 'Full time', 'employee_id' => '1','date'=> '03-04-2026','status'=> 'present',  'created_at' => now(), 'updated_at'=> now()],
             ['shift' => 'Full time', 'employee_id' => '2','date'=> '03-04-2026','status'=> 'present',  'created_at' => now(), 'updated_at'=> now()],
             ['shift' => 'Full time', 'employee_id' => '3','date'=> '03-04-2026','status'=> 'present',  'created_at' => now(), 'updated_at'=> now()],
         
        ]);
    }
}
