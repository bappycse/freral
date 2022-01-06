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
            $table->string('order_no')->unique();
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('biller_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->onDelete('cascade');
            $table->boolean('pos')->default(0);

            $table->foreignId('country_id')->nullable()->constrained('countries')->onDelete('cascade');
            $table->foreignId('division_id')->nullable()->constrained('divisions')->onDelete('cascade');
            $table->foreignId('district_id')->nullable()->constrained('districts')->onDelete('cascade');
            $table->foreignId('area_id')->nullable()->constrained('areas')->onDelete('cascade');

            $table->foreignId('billing_country_id')->nullable()->constrained('countries')->onDelete('cascade');
            $table->foreignId('billing_division_id')->nullable()->constrained('divisions')->onDelete('cascade');
            $table->foreignId('billing_district_id')->nullable()->constrained('districts')->onDelete('cascade');
            $table->foreignId('billing_area_id')->nullable()->constrained('areas')->onDelete('cascade');

            $table->boolean('product_order_publish')->default(1);
            $table->enum('customer_type',['register','guest'])->default('register');//n

            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->longText('address')->nullable();
            $table->string('company')->nullable();
            $table->string('reference_no')->nullable();

            $table->string('billing_name')->nullable();
            $table->string('billing_email')->nullable();
            $table->string('billing_phone')->nullable();
            $table->longText('billing_address')->nullable();
            $table->string('billing_company')->nullable();

            $table->string('comments')->nullable();
            $table->string('payment_getway')->nullable();

            $table->decimal('total_amount')->nullable();
            $table->decimal('discounts')->default(0);

            $table->string('coupon_code')->nullable();
            $table->string('coupon_type')->nullable();//n
            $table->decimal('coupon_discount')->nullable();

            $table->foreignId('tax_rate_id')->nullable()->constrained('tax_rates')->onDelete('cascade');//n
            $table->decimal('taxes_value')->default(0);

            $table->decimal('sub_total')->nullable();
            // $table->decimal('delivary_charge')->nullable();
            $table->string('shipping_type')->nullable();//n
            $table->string('shipping_time')->nullable();//n
            $table->decimal('shipping_charge')->nullable();

            $table->decimal('grand_total')->nullable();
            
            $table->decimal('paid')->nullable();//n
            $table->decimal('due')->nullable();//n
            $table->string('payment_status')->nullable();
            $table->string('attachment')->nullable();
            $table->string('payment_term')->nullable();
            // $table->tinyInteger('order_status')->default(1)->comment('pending=1, complete=2, cancel=0');

            $table->string('order_status')->nullable();
            $table->longText('sale_note')->nullable();
            $table->longText('staff_note')->nullable();
            $table->date('order_date')->nullable();

            $table->string('reson_for_cancellation')->nullable();//n
            $table->string('terms_and_condition')->nullable();//n
            $table->string('transaction_id')->nullable();
            $table->integer('process_by')->nullable();//n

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
