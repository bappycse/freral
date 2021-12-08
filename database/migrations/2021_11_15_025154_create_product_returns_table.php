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
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('biller_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');

            $table->string('note');  
            $table->string('staff_note');
            $table->string('reference_no')->nullable();

            $table->decimal('total_amount')->nullable();
            $table->decimal('discounts')->nullable();

            $table->string('coupon_code')->nullable();
            $table->string('coupon_type')->nullable();
            $table->decimal('coupon_discount')->nullable();

            $table->decimal('sub_total')->nullable();
            $table->decimal('delivary_charge')->nullable();
            $table->decimal('grand_total')->nullable();

            $table->foreignId('tax_rate_id')->nullable()->constrained('tax_rates')->onDelete('cascade');
            $table->decimal('taxes_value')->default(0);

            $table->string('shipping_type')->nullable();
            $table->string('shipping_time')->nullable();
            $table->decimal('shipping_value')->nullable();

            $table->string('reson_for_cancellation')->nullable();
            $table->string('terms_and_condition')->nullable();
            $table->string('transaction_id')->nullable();
            $table->integer('process_by')->nullable();
            $table->decimal('paid'); 
            $table->decimal('surcharge');
            $table->string('attachment');
            $table->string('hash');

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
