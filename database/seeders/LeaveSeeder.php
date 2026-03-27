<?php
namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('leaves') -> insert([
            ['user_id' => 1, 'leave_type' => 'vocation','start_date'=> '03-04-2026','end_date'=>'03-04-2067','status'=> 'present', 'reason'=>'vocation',  'created_at' => now(), 'updated_at'=> now()],
             ['user_id' => 2, 'leave_type' => 'vocation','start_date'=> '03-04-2026','end_date'=>'03-04-2067','status'=> 'present', 'reason'=>'vocation',  'created_at' => now(), 'updated_at'=> now()],

             ['user_id' => 3, 'leave_type' => 'vocation','start_date'=> '03-04-2026','end_date'=>'03-04-2067','status'=> 'present', 'reason'=>'vocation',  'created_at' => now(), 'updated_at'=> now()],

        ]);
    }
}
