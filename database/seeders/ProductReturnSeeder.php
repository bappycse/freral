<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductReturnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('purchases')->insert([
            'customer_id' =>1,
            'biller_id' =>1,
            'warehouse_id' =>1,
            'tax_rate_id' =>1,
            'note' =>'abc',
            'staff_note' =>'abc',

            'reference_no' =>1234,
            'total_amount' =>3000,
            'discounts' =>14,
            'coupon_code' =>'jhdfhjsay',
            'coupon_type' =>"flate",
            'coupon_discount' =>150,
            'sub_total' =>1000,
            'delivary_charge' =>50,
            'grand_total' =>950,

            'payment_status' =>1,
            'order_status' =>0,
            'process_by' =>1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('purchases')->insert([
            'customer_id' =>1,
            'biller_id' =>1,
            'warehouse_id' =>1,
            'tax_rate_id' =>1,
            'note' =>'abc',
            'staff_note' =>'abc',
            
            'reference_no' =>1234,
            'total_amount' =>3000,
            'discounts' =>14,
            'coupon_code' =>'jhdfhjsay',
            'coupon_type' =>"flate",
            'coupon_discount' =>150,
            'sub_total' =>1000,
            'delivary_charge' =>50,
            'grand_total' =>950,

            'payment_status' =>1,
            'order_status' =>0,
            'process_by' =>1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('purchases')->insert([
            'customer_id' =>1,
            'biller_id' =>1,
            'warehouse_id' =>1,
            'tax_rate_id' =>1,
            'note' =>'abc',
            'staff_note' =>'abc',
            
            'reference_no' =>1234,
            'total_amount' =>3000,
            'discounts' =>14,
            'coupon_code' =>'jhdfhjsay',
            'coupon_type' =>"flate",
            'coupon_discount' =>150,
            'sub_total' =>1000,
            'delivary_charge' =>50,
            'grand_total' =>950,

            'payment_status' =>1,
            'order_status' =>0,
            'process_by' =>1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
    }

}
