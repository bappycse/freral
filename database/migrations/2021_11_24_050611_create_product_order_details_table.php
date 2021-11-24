<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductOrderDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_order_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_order_id')->nullable()->constrained('product_orders')->onDelete('cascade');
            $table->foreignId('product_id')->nullable()->constrained('products')->onDelete('cascade');
            $table->integer('option_id')->nullable();
            $table->decimal('net_unit_price')->nullable();
            $table->decimal('unit_price')->nullable();
            $table->decimal('quantity')->nullable();
            
            // Warehouse maybe gone to product_oders table
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->onDelete('cascade');
            $table->decimal('item_tax')->nullable();
            $table->foreignId('tax_rate_id')->nullable()->constrained('tax_rates')->onDelete('cascade');
            $table->string('discount')->nullable();
            $table->decimal('item_discount')->nullable();
            $table->decimal('subtotal')->nullable();
            $table->string('serial_no')->nullable();
            $table->decimal('real_unit_price')->nullable();
            $table->foreignId('product_unit_id')->nullable()->constrained('product_units')->onDelete('cascade');
            $table->decimal('unit_quantity')->nullable();
            $table->string('comment')->nullable();
            $table->string('gst')->nullable();
            $table->string('cgst')->nullable();
            $table->string('sgdt')->nullable();
            $table->string('igst')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_order_details');
    }
}
