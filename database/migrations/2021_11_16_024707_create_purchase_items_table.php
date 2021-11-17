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
            // $table->foreignId('purchase_id')->constrained('')->onDelete('cascade');
            // $table->foreignId('transfer_id')->constrained('')->onDelete('cascade');
            // $table->foreignId('product_id')->constrained('')->onDelete('cascade');
            // $table->foreignId('option_id')->constrained('')->onDelete('cascade');
            // $table->foreignId('warehouse_id')->constrained('')->onDelete('cascade');
            // $table->foreignId('tax_rate_id')->constrained('')->onDelete('cascade');
            // $table->foreignId('product_unit_id')->constrained('')->onDelete('cascade');
            // $table->string('product_code');
            // $table->decimal('net_unit_cost');
            // $table->decimal('quantity');
            // $table->decimal('item_tax');
            // $table->string('tax');
            // $table->string('discount');
            // $table->decimal('item_discount');
            // $table->date('expiry');
            // $table->decimal('subtotal');
            // $table->decimal('quantity_balance');
            // $table->date('date');
            // $table->decimal('unit_cost');
            // $table->decimal('real_unit_cost');
            // $table->decimal('quantity_received');
            // $table->string('supplier_part_no');
            // $table->string('product_unit_code');
            // $table->decimal('unit_quantity');
            // $table->decimal('gst');
            // $table->decimal('cgst');
            // $table->decimal('sgst');
            // $table->decimal('igst');
            // $table->decimal('base_unit_cost');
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
