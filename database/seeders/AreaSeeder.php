<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('areas')->insert([
            'district_id'=>1,
            'name' => 'Model Town',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
    }
}
