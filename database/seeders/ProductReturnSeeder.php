<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductReturnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('product_returns')->insert([
            'order_no'=> Str::random(10),
            'customer_id' =>1,
            'warehouse_id' =>1,
            'product_order_publish'=>1,
            'name' =>"Abul",
            'email' =>'abdul2gmail.com',
            'phone' =>'01784236945',
            'address' =>'Chuadanga, Khulna, Bangladesh',
            'reference_no' =>'SALE6009',
            'company' =>'WebArtsFactory',
            'division_id' =>1,
            'district_id' =>1,
            'area_id' =>1,
            'country_id' =>1,
            
            'billing_name' =>"Abul",
            'billing_company' =>"Dhaka",
            'billing_address' =>"Euroasia",
            'billing_email' =>"abul@email.com",
            'billing_phone' =>"0129938237",
            'billing_country_id' =>1,
            'billing_division_id' =>1,
            'billing_district_id' =>1,
            'billing_area_id' =>1,

            'comments' =>"Nice",
            'payment_getway' =>"Bkash",
            'total_amount' =>1024,
            'discounts' =>14,
            'coupon_code' =>'jhdfhjsay',
            'coupon_type' =>"flate",
            'coupon_discount' =>10,
            'sub_total' =>1000,
            'shipping_charge' =>50,
            'grand_total' =>950,
            'order_status' =>'Complete',
            'sale_note' =>1,
            'staff_note' =>1,
            'order_date' =>'2022-01-03',

            'payment_status' =>1,
            'process_by' =>1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('product_returns')->insert([
            'order_no'=> Str::random(10),
            'customer_id' =>1,
            'warehouse_id' =>1,
            'product_order_publish'=>1,
            'name' =>"Abul",
            'email' =>'abdul2gmail.com',
            'phone' =>'01784236945',
            'address' =>'Chuadanga, Khulna, Bangladesh',
            'reference_no' =>'SALE6009',
            'company' =>'WebArtsFactory',
            'division_id' =>1,
            'district_id' =>1,
            'area_id' =>1,
            'country_id' =>1,
            
            'billing_name' =>"Abul",
            'billing_company' =>"Dhaka",
            'billing_address' =>"Euroasia",
            'billing_email' =>"abul@email.com",
            'billing_phone' =>"0129938237",
            'billing_country_id' =>1,
            'billing_division_id' =>1,
            'billing_district_id' =>1,
            'billing_area_id' =>1,

            'comments' =>"Nice",
            'payment_getway' =>"Bkash",
            'total_amount' =>1024,
            'discounts' =>14,
            'coupon_code' =>'jhdfhjsay',
            'coupon_type' =>"flate",
            'coupon_discount' =>10,
            'sub_total' =>1000,
            'shipping_charge' =>50,
            'grand_total' =>950,
            'order_status' =>'Complete',
            'sale_note' =>1,
            'staff_note' =>1,
            'order_date' =>'2022-01-03',

            'payment_status' =>1,
            'process_by' =>1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('product_returns')->insert([
            'order_no'=> Str::random(10),
            'customer_id' =>1,
            'warehouse_id' =>1,
            'product_order_publish'=>1,
            'name' =>"Abul",
            'email' =>'abdul2gmail.com',
            'phone' =>'01784236945',
            'address' =>'Chuadanga, Khulna, Bangladesh',
            'reference_no' =>'SALE6009',
            'company' =>'WebArtsFactory',
            'division_id' =>1,
            'district_id' =>1,
            'area_id' =>1,
            'country_id' =>1,
            
            'billing_name' =>"Abul",
            'billing_company' =>"Dhaka",
            'billing_address' =>"Euroasia",
            'billing_email' =>"abul@email.com",
            'billing_phone' =>"0129938237",
            'billing_country_id' =>1,
            'billing_division_id' =>1,
            'billing_district_id' =>1,
            'billing_area_id' =>1,

            'comments' =>"Nice",
            'payment_getway' =>"Bkash",
            'total_amount' =>1024,
            'discounts' =>14,
            'coupon_code' =>'jhdfhjsay',
            'coupon_type' =>"flate",
            'coupon_discount' =>10,
            'sub_total' =>1000,
            'shipping_charge' =>50,
            'grand_total' =>950,
            'order_status' =>'Complete',
            'sale_note' =>1,
            'staff_note' =>1,
            'order_date' =>'2022-01-03',

            'payment_status' =>1,
            'process_by' =>1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
    }

}
