<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales_items', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('sale_id')->constrained('sales')->onDelete('cascade');
            // $table->foreignId('product_id')->constrained('sales')->onDelete('cascade');
            // $table->string('product_code');
            // $table->string('product_name');
            // $table->integer('option_id');
            // $table->decimal('net_unit_price');
            // $table->decimal('unit_price');
            // $table->decimal('quantity');
            // $table->integer('warehouse_id');
            // $table->decimal('item_tax');
            // $table->foeignId('tax_rate_id')->constrained('tax_rates')->onDelete('cascade');
            // $table->string('discount');
            // $table->decimal('item_discount');
            // $table->decimal('subtotal');
            // $table->string('serial_no');
            // $table->decimal('real_unit_price');
            // $table->foreignId('product_unit_id')->constrained('product_units')->onDelete('cascade');
            // $table->decimal('unit_quantity');
            // $table->string('comment');
            // $table->string('gst');
            // $table->string('cgst');
            // $table->string('sgdt');
            // $table->string('igst');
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
        Schema::dropIfExists('sales_items');
    }
}
