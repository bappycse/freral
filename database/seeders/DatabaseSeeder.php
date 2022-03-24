<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $this->call([

            PermissionTableSeeder::class,
            UserTableSeeder::class,
            SliderSeeder::class,
            SiteSettingSeeder::class,
            SiteSettingDetailsSeeder::class,
            CategorySeeder::class,
            BrandSeeder::class,
            ProductSizeSeeder::class,
            ProductColorSeeder::class,
            ManufactureCountrySeeder::class,
            ProductAvailabilitySeeder::class,
            ProductUnitSeeder::class,
            ProductSeeder::class,
            SiteUriSeeder::class,
            WarehouseSeeder::class,
            ProductQuantitySeeder::class,
            ProductPriceSeeder::class,
            CategoryProductSeeder::class,
            BrandCategorySeeder::class,
            ProductImageSeeder::class,
            ReletedProductSeeder::class,
            BlogSeeder::class,
            EurTubSeeder::class,
            PromoAdSeeder::class,
            SocialEventSeeder::class,
            CountrySeeder::class,
            DivisionSeeder::class,
            DistrictSeeder::class,
            AreaSeeder::class,
            SupplierSeeder::class,
            CustomerSeeder::class,
            CustomerAddressSeeder::class,
            CouponSeeder::class,
            GroupProductSeeder::class,
            TaxRateSeeder::class,
            CustomerGroupSeeder::class,
            CurrencySeeder::class,
            ProductOrderSeeder::class,
            ProductOrderItemSeeder::class,
            // PurchaseSeeder::class,
            // PurchaseItemSeeder::class,
            // PurchaseRuturnSeeder::class,
            // PurchaseRuturnItemSeeder::class,
            TransferSeeder::class,
            TransferItemSeeder::class,
            ProductReturnSeeder::class,
            ProductReturnItemSeeder::class,
            QuotationSeeder::class,
            SystemSettingSeeder::class,
            SupplierPaymnetSeeder::class,
            CustomerPaymentSeeder::class,
        
        ]);
    }
}
