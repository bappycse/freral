<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductReturnsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_returns', function (Blueprint $table) {
            $table->id();
            // $table->string('reference_no');
            // $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            // $table->foreignId('biller_id')->constrained('billers')->onDelete('cascade');
            // $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            // $table->foreignId('order_tax_id')->constrained('')->onDelete('cascade');
            // $table->string('customer');
            // $table->string('biller');  
            // $table->string('note');  
            // $table->string('staff_note');  
            // $table->decimal('total');  
            // $table->decimal('product_discount');  
            // $table->string('order_discount_id');  
            // $table->decimal('total_discount');  
            // $table->decimal('order_discount');  
            // $table->decimal('product_tax'); 
            // $table->decimal('order_tax'); 
            // $table->decimal('total_tax'); 
            // $table->decimal('grand_total'); 
            // $table->smallInteger('total_items'); 
            // $table->decimal('paid'); 
            // $table->decimal('surcharge');
            // $table->string('attachment');
            // $table->string('hash');
            // $table->decimal('shipping');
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
        Schema::dropIfExists('product_returns');
    }
}
