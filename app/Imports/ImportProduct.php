<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\ProductPrice;
use App\Models\Warehouse;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class ImportProduct implements ToCollection, WithStartRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */

    public function startRow(): int
    {
        return 2;
    }

    // public function model(array $row)
    // {
    //     return new Product([
    //         'sku' => $row[0],
    //         'name' => $row[1],
    //         'product_type' => $row[2],
    //         'cost_price' => $row[3],
    //         'stock_aleart' => $row[4],
    //         'publish' => $row[6],
    //         'stock_avilability' => $row[5],
    //         'brand_id' => $row[7],
    //         'product_size_id' => $row[8],
    //         'product_color_id' => $row[9],
    //         'product_unit_id' => $row[10],

    //         'weight' => $row[11],
    //         'length' => $row[12],
    //         'width' => $row[13],
    //         'height' => $row[14],

    //         'product_created_date' => date('Y-m-d', strtotime($row[15])),
    //         'product_exp_date' => date('Y-m-d', strtotime($row[16])),
    //         'packaging' => $row[17],
    //         'mfr_part_number' => $row[18],

    //         'description' => $row[19],
    //         'short_description' => $row[20],
    //         'specifications' => $row[21],
    //         'warning' => $row[22],

    //         'meta_title' => $row[23],
    //         'meta_keyword' => $row[24],
    //         'meta_description' => $row[25],
    //     ]);

    // }

    public function collection(Collection $rows)
    {
        $warehouses = Warehouse::all();

        foreach ($rows as $row) {
            $product = Product::create([
                'sku' => $row[0],
                'name' => $row[1],
                'product_type' => $row[2],
                'cost_price' => $row[3],
                'stock_aleart' => $row[4],
                'publish' => $row[6],
                'stock_avilability' => $row[5],
                'brand_id' => $row[7],
                'product_size_id' => $row[8],
                'product_color_id' => $row[9],
                'product_unit_id' => $row[10],

                'weight' => $row[11],
                'length' => $row[12],
                'width' => $row[13],
                'height' => $row[14],

                'product_created_date' =>date('Y-m-d', strtotime($row[15])),
                'product_exp_date' => date('Y-m-d', strtotime($row[16])),
                'packaging' => $row[17],
                'mfr_part_number' => $row[18],

                'description' => $row[19],
                'short_description' => $row[20],
                'specifications' => $row[21],
                'warning' => $row[22],

                'meta_title' => $row[23],
                'meta_keyword' => $row[24],
                'meta_description' => $row[25],
            ]);

            foreach ($warehouses as $item) {
                ProductPrice::create([
                    'product_id' => $product->id,
                    'warehouse_id' => $item->id,
                    'price' => 0,
                    'offer_price' => 0,
                    'quantity' => 0,
                    'offer_start_date' => 0,
                    'offer_end_date' => 0,
                    'tier_price_one' => 0,
                    'tier_quantity_one' => 0,
                    'tier_price_two' => 0,
                    'tier_quantity_two' => 0,
                    'tier_price_three' => 0,
                    'tier_quantity_three' => 0,
                ]);
            }
        }
    }
}
