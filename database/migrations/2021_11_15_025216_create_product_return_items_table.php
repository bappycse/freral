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
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('product_return_id')->constrained('product_returns')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');  
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');    
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->foreignId('product_size_id')->nullable()->constrained('product_sizes')->onDelete('cascade');
            $table->foreignId('product_color_id')->nullable()->constrained('product_colors')->onDelete('cascade');
 
            $table->string('serial_no')->nullable(); 
            $table->string('product_name')->nullable();
            $table->string('product_sku')->nullable();
            $table->string('product_type')->nullable();
            // $table->string('product_unit_code');
            $table->decimal('cost_price')->nullable();
            $table->decimal('unit_price')->nullable();
            $table->decimal('unit_discount')->nullable();
            $table->decimal('price')->nullable();
            $table->decimal('quantity')->nullable();
            $table->decimal('total_discount')->nullable();
            $table->decimal('subtotal')->nullable(); 
            $table->foreignId('tax_rate_id')->nullable()->constrained('tax_rates')->onDelete('cascade');
            $table->decimal('taxes_value')->default(0);
            $table->decimal('total_amount')->nullable();
            $table->string('payment_status')->nullable();
            $table->string('order_status')->nullable();

            $table->boolean('status')->default(1);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamp('created_at')->useCurrent();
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
