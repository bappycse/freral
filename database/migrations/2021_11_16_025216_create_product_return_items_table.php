<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductReturnItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_return_items', function (Blueprint $table) {
            $table->id();
            // $table->string('reference_no');
            // $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            // $table->foreignId('product_return_id')->constrained('')->onDelete('cascade');
            // $table->foreignId('option_id')->constrained('')->onDelete('cascade');  
            // $table->foreignId('warehouse_id')->constrained('')->onDelete('cascade');  
            // $table->foreignId('tax_rate_id')->constrained('')->onDelete('cascade');  
            // $table->foreignId('product_unit_id')->constrained('')->onDelete('cascade');  
            // $table->decimal('net_unit_price');  
            // $table->decimal('unit_price');  
            // $table->decimal('quantity');  
            // $table->decimal('item_tax');  
            // $table->string('tax');  
            // $table->string('discount');  
            // $table->decimal('item_discount'); 
            // $table->decimal('subtotal'); 
            // $table->string('serial_no'); 
            // $table->decimal('real_unit_price'); 
            // // $table->string('product_unit_code'); 
            // $table->decimal('unit_quantity');
            // $table->string('comment');
            // $table->decimal('gst');
            // $table->decimal('cgst');
            // $table->decimal('sgst');
            // $table->decimal('igst');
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
        Schema::dropIfExists('product_return_items');
    }
}
