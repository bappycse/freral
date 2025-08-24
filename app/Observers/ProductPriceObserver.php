<?php

namespace App\Observers;

use App\Models\ProductPrice;
use Illuminate\Support\Facades\Log;

class ProductPriceObserver
{
    protected $api;

    public function __construct( )
    {

    }
    /**
     * Handle the ProductPrice "created" event.
     *
     * @param  \App\Models\ProductPrice  $productPrice
     * @return void
     */
    public function created(ProductPrice $productPrice)
    {
        //
    }

    /**
     * Handle the ProductPrice "updated" event.
     *
     * @param  \App\Models\ProductPrice  $productPrice
     * @return void
     */
    public function updated(ProductPrice $productPrice)
    {
        if ($productPrice->wasChanged('price2')) {
            // use product relation for payload
           Log::info($productPrice);
           dd($productPrice);
            //$this->api->updateProduct($productPrice->product, 'price_updated');
        }

        if ($productPrice->wasChanged('quantity')) {
            //$this->api->updateStock($productPrice, 'quantity_updated');
        }
    }

    /**
     * Handle the ProductPrice "deleted" event.
     *
     * @param  \App\Models\ProductPrice  $productPrice
     * @return void
     */
    public function deleted(ProductPrice $productPrice)
    {
        //
    }

    /**
     * Handle the ProductPrice "restored" event.
     *
     * @param  \App\Models\ProductPrice  $productPrice
     * @return void
     */
    public function restored(ProductPrice $productPrice)
    {
        //
    }

    /**
     * Handle the ProductPrice "force deleted" event.
     *
     * @param  \App\Models\ProductPrice  $productPrice
     * @return void
     */
    public function forceDeleted(ProductPrice $productPrice)
    {
        //
    }
}
