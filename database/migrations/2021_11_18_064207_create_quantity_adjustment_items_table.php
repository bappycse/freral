<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuantityAdjustmentItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quantity_adjustment_items', function (Blueprint $table) {
            // $table->id();
            // $table->foreignId('adjustment_id')->constrained('quantity_adjustments')->onDelete('casecade')->nullable();
            // $table->foreignId('product_id')->constrained('products')->onDelete('casecade')->nullable();
            // $table->decimal('quantity')->nullable();
            // $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('casecade')->nullable();
            // $table->varchar('serial_no')->nullable();
            // $table->varchar('type')->nullable();
            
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
        Schema::dropIfExists('quantity_adjustment_items');
    }
}
