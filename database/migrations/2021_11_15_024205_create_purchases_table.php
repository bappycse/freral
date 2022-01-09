<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchasesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->date('order_date')->nullable();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->foreignId('tax_rate_id')->constrained('tax_rates')->onDelete('cascade');
            $table->foreignId('biller_id')->constrained('users')->onDelete('cascade');
            

            // $table->foreignId('division_id')->nullable()->constrained('divisions')->onDelete('cascade');
            // $table->foreignId('district_id')->nullable()->constrained('districts')->onDelete('cascade');
            // $table->foreignId('area_id')->nullable()->constrained('areas')->onDelete('cascade');

            // $table->foreignId('billing_division_id')->nullable()->constrained('divisions')->onDelete('cascade');
            // $table->foreignId('billing_district_id')->nullable()->constrained('districts')->onDelete('cascade');
            // $table->foreignId('billing_area_id')->nullable()->constrained('areas')->onDelete('cascade');

            $table->boolean('purchase_order_publish')->nullable();
            $table->string('supplier_type')->default('register');
            // $table->string('name')->nullable();
            // $table->string('email')->nullable();
            // $table->string('phone')->nullable();
            $table->string('reference_no')->nullable();
            $table->string('company')->nullable();
            $table->tinyInteger('order_status')->default(1)->comment('pending=1, complete=2, cancel=0');
            $table->decimal('grand_total')->nullable();
            $table->decimal('paid')->nullable();
            $table->tinyInteger('payment_status')->default(1)->comment('pending=1, paid=2, partial=3, due=0');
            
            // $table->longText('address')->nullable();
            // $table->string('country_id')->nullable();
            // $table->string('billing_name')->nullable();
            // $table->string('billing_company')->nullable();
            // $table->longText('billing_address');
            // $table->string('billing_zip')->nullable();
            // $table->string('billing_country_id')->nullable();
            // $table->string('billing_email')->nullable();
            // $table->string('billing_phone')->nullable();

            $table->string('note')->nullable();
            $table->decimal('total')->nullable();
            // $table->decimal('product_discount')->nullable();
            // $table->decimal('total_discount')->nullable();
            $table->decimal('product_tax')->nullable();
            $table->decimal('order_tax')->nullable();
            $table->decimal('total_tax')->nullable();
            $table->string('taxes_value')->nullable();
            $table->decimal('shipping_charge')->nullable();
            $table->string('shipping_type')->nullable();
            $table->integer('discount_amount')->nullable();

            $table->string('attachment')->nullable();
            $table->string('payment_term')->nullable();
            $table->string('payment_getway')->nullable();
            $table->integer('sub_total')->nullable();
            $table->integer('total_amount')->nullable();
            $table->date('purchase_date')->nullable();
            
            $table->string('reson_for_cancellation')->nullable();
            $table->string('terms_and_condition')->nullable();
            $table->string('transaction_id')->nullable();
            $table->integer('process_by')->nullable();
            $table->date('due_date')->nullable();
            $table->decimal('surcharge')->nullable();
            $table->string('return_purchase_ref')->nullable();
            $table->decimal('return_purchase_total')->nullable();
            
            // $table->decimal('cgst')->nullable();
            // $table->decimal('sgst')->nullable();
            // $table->decimal('igst')->nullable();
            $table->string('sale_note')->nullable();
            $table->string('staff_note')->nullable();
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
        Schema::dropIfExists('purchases');
    }
}
