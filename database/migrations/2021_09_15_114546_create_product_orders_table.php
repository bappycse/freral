<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_orders', function (Blueprint $table) {
            $table->id();
            $table->date('order_date')->nullable();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade')->nullable();
            $table->foreignId('biller_id')->nullable()->constrained('users')->onDelete('cascade')->nullable();
            $table->foreignId('division_id')->constrained()->onDelete('cascade')->nullable();
            $table->foreignId('district_id')->constrained()->onDelete('cascade')->nullable();
            $table->foreignId('area_id')->constrained()->onDelete('cascade')->nullable();
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->onDelete('cascade');

            // Relation(Formate Laravel-v:7)
            $table->foreign('billing_division_id')->references('id')->on('divisions')->nullable();
            $table->unsignedBigInteger('billing_division_id')->nullable();

            $table->foreign('billing_district_id')->references('id')->on('districts')->nullable();
            $table->unsignedBigInteger('billing_district_id')->nullable();

            $table->foreign('billing_area_id')->references('id')->on('areas')->nullable();
            $table->unsignedBigInteger('billing_area_id')->nullable();

            $table->string('attachment')->nullable();
            $table->boolean('product_order_publish');
            $table->string('customer_type')->default('register');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('reference_no')->nullable();
            $table->string('company')->nullable();
            $table->string('sale_status')->nullable();
            $table->decimal('grand_total')->nullable();
            $table->decimal('paid')->nullable();
            $table->string('payment_status')->nullable();
            $table->string('payment_term')->nullable();
            $table->string('sale_note')->nullable();
            $table->string('staff_note')->nullable();

            $table->longText('address');
            $table->string('zip')->nullable();
            $table->string('country_id')->nullable();
            $table->string('billing_name')->nullable();
            $table->string('billing_company')->nullable();
            $table->longText('billing_address');
            $table->string('billing_zip')->nullable();
            $table->string('billing_country_id')->nullable();
            $table->string('billing_email')->nullable();
            $table->string('billing_phone')->nullable();

            $table->string('comments')->nullable();
            $table->string('payment_getway')->nullable();
            $table->integer('subtotal_amount')->nullable();
            $table->string('coupon_value')->default('0');
            $table->integer('coupon_discount')->nullable();
            $table->string('taxes_value')->nullable();

            $table->string('shipping_type')->nullable();
            $table->string('shipping_time')->nullable();
            $table->integer('shipping_value')->nullable();
            $table->integer('discount_amount')->nullable();
            $table->integer('total_amount')->nullable();
            $table->integer('order_status')->nullable();
            $table->string('reson_for_cancellation')->nullable();
            $table->string('terms_and_condition')->nullable();
            $table->string('transaction_id')->nullable();
            $table->integer('process_by')->nullable();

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
        Schema::dropIfExists('product_orders');
    }
}
