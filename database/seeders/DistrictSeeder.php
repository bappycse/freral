<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('districts')->insert([
            'division_id'=>1,
            'name' => 'Keranigonj',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
    }
}
