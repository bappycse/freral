<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('transfers')->insert([
            'warehouse_id'=>1,
            'to_warehouse_id'=>2,
            'note'=>'sfsdfsdfsdfsdfsdfsdfs note',
            'total'=>20,
            'total_tax'=>20,
            'grand_total'=>100,
            'date'=>"2022-01-05",
            'shipping'=>50,
            'attachment'=>"jahid.pdf",
            'reference_no'=>"kjldjfgd123",
            'status'=>1,
            'updated_by'=>1,
            'created_by'=>1,
        ]);
        DB::table('transfers')->insert([
            'warehouse_id'=>1,
            'to_warehouse_id'=>2,
            'note'=>'sfsdfsdfsdfsdfsdfsdfs note',
            'total'=>50,
            'total_tax'=>30,
            'grand_total'=>250,
            'date'=>"2022-01-05",
            'shipping'=>75,
            'attachment'=>"jahid.pdf",
            'reference_no'=>"5456kjldjfgd123",
            'status'=>1,
            'updated_by'=>1,
            'created_by'=>1,
        ]);
    }
}
