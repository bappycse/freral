<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('brands')->insert([
            'brand_name'=> '3DAMO',
            'slug' => '3DAMO-1',
            'logo' => '/images//brand/01.png',
            'logo_alt' => '3DAMO',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> '3W CLINIC',
            'slug' => '3W-CLINIC-2',
            'logo' => '/images//brand/02.png',
            'logo_alt' => '3W-CLINIC',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> '4711',
            'slug' => '4711-3',
            'logo' => '/images//brand/03.png',
            'logo_alt' => '4711',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);


        DB::table('brands')->insert([
            'brand_name'=> '4K PLUS',
            'slug' => '4K-PLUS-4',
            'logo' => '/images//brand/04.png',
            'logo_alt' => '4K-PLUS',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'ACTIKID',
            'slug' => 'ACTIKID-5',
            'logo' => '/images//brand/05.png',
            'logo_alt' => 'ACTIKID',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'AICHUN BEAUTY',
            'slug' => 'AICHUN-BEAUTY-6',
            'logo' => '/images//brand/06.png',
            'logo_alt' => 'AICHUN-BEAUTY',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'AL HARAMAIN',
            'slug' => 'AL-HARAMAIN-7',
            'logo' => '/images//brand/07.png',
            'logo_alt' => 'AL-HARAMAIN',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'ALBERTO BALSAM',
            'slug' => 'ALBERTO-BALSAM-8',
            'logo' => '/images//brand/01.png',
            'logo_alt' => 'ALBERTO-BALSAM',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('brands')->insert([
            'brand_name'=> 'ALPECIN',
            'slug' => 'ALPECIN-9',
            'logo' => '/images//brand/02.png',
            'logo_alt' => 'ALPECIN',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'ALWAYS',
            'slug' => 'ALWAYS-10',
            'logo' => '/images//brand/03.png',
            'logo_alt' => 'ALWAYS',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'AMERICAN CREW',
            'slug' => 'AMERICAN-CREW-11',
            'logo' => '/images//brand/04.png',
            'logo_alt' => 'AMERICAN-CREW',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'ANASTASIA',
            'slug' => 'ANASTASI-12',
            'logo' => '/images//brand/05.png',
            'logo_alt' => 'ANASTASIA',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'ANCHUYT',
            'slug' => 'ANCHUYT-13',
            'logo' => '/images//brand/06.png',
            'logo_alt' => 'ANCHUYT',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'ANOVIA',
            'slug' => 'ANOVIA-14',
            'logo' => '/images//brand/07.png',
            'logo_alt' => 'ANOVIA',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('brands')->insert([
            'brand_name'=> 'AQUAFRESH',
            'slug' => 'AQUAFRESH-15',
            'logo' => '/images//brand/02.png',
            'logo_alt' => 'AQUAFRESH',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'AR',
            'slug' => 'AR-16',
            'logo' => '/images//brand/01.png',
            'logo_alt' => 'AR',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'ASDA',
            'slug' => 'ASDA-17',
            'logo' => '/images//brand/03.png',
            'logo_alt' => 'ASDA',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'ASTRAL',
            'slug' => 'ASTRAL-18',
            'logo' => '/images//brand/04.png',
            'logo_alt' => 'ASTRAL',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'AUSSIE',
            'slug' => 'AUSSIE-19',
            'logo' => '/images//brand/05.png',
            'logo_alt' => 'AUSSIE',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('brands')->insert([
            'brand_name'=> 'ATHENA',
            'slug' => 'ATHENA-20',
            'logo' => '/images//brand/06.png',
            'logo_alt' => 'ATHENA',
            'logo_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'banner' => '/images//brand/01.png',
            'banner_alt' => 'banner-photo',
            'banner_description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus metus turpis, tristique non imperdiet id, tempus quis felis',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

    }
}
