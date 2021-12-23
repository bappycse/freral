<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');
            // $table->foreignId('transfer_id')->constrained('transfers')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            // $table->foreignId('option_id')->constrained('')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');

            $table->foreignId('tax_rate_id')->nullable()->constrained('tax_rates')->onDelete('cascade');
            $table->foreignId('product_unit_id')->nullable()->constrained('product_units')->onDelete('cascade');
            $table->foreignId('brand_id')->nullable()->constrained('brands')->onDelete('cascade');
            $table->foreignId('product_size_id')->nullable()->constrained('product_sizes')->onDelete('cascade');
            $table->foreignId('product_color_id')->nullable()->constrained('product_colors')->onDelete('cascade');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->onDelete('cascade');

            $table->string('product_name')->nullable();
            $table->string('product_sku')->nullable();
            // $table->string('cost_price')->nullable();
            // $table->string('unit_price')->nullable();
            // $table->string('unit_discount')->nullable();
            $table->string('price')->nullable();
            // $table->string('total_discount')->nullable();
            $table->string('taxes_value')->nullable();
            $table->string('total_amount')->nullable();
            $table->string('product_type')->nullable();

            //unit_cost haven't available any table's column
            $table->integer('option_id')->nullable();
            $table->decimal('net_unit_cost')->nullable();
            $table->decimal('unit_cost')->nullable();
            $table->decimal('quantity')->nullable();
            $table->decimal('base_unit_cost')->nullable();

            $table->decimal('item_tax')->nullable();
            $table->string('discount')->nullable();
            $table->decimal('item_discount')->nullable();
            $table->date('expiry')->nullable();
            $table->date('date')->nullable();

            $table->decimal('subtotal')->nullable();
            $table->decimal('real_unit_cost')->nullable();
            $table->decimal('quantity_received')->nullable();
            $table->string('supplier_part_no')->nullable();

            // $table->decimal('gst')->nullable();
            // $table->decimal('cgst')->nullable();
            // $table->decimal('sgst')->nullable();
            // $table->decimal('igst')->nullable();
            $table->boolean('status')->default(1);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('purchase_items');
    }
}
