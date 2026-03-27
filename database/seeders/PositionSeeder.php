<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('positions') -> insert([
             ['postion_title' => 'Web Developer', 'location' => 'vocation','salary'=> '123','category'=> 'HR',  'created_at' => now(), 'updated_at'=> now()],
        ]); 
    }
}
