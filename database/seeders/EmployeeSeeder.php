<?php
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table ('employees')->insert([
            ['employeeinfo_id'=> 1, 'gmail'=> 'dariya@gmail.com'],
            ['employeeinfo_id'=> 3, 'gmail'=> 'dariya@gmail.com'],
            ['employeeinfo_id'=> 2, 'gmail'=> 'dariya@gmail.com'],

    
        ]);
      
    }
}
