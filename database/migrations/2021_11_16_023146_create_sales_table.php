<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sales', function (Blueprint $table) {
            // $table->id();
            // // $table->timestamp('date');
            // $table->varchar('reference_no');
            // $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('cascade');
            // // $table->varchar('customer');
            // // $table->foreignId('biller_id')->nullable()->constrained('biller')->onDelete('cascade');
            // // $table->varchar('biller');
            // $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->onDelete('cascade');
            // $table->varchar('note');
            // $table->varchar('staff_note');
            // $table->decimal('total');
            // $table->decimal('product_discount');
            // $table->varchar('order_discount_id')->unique();
            // $table->decimal('total_discount');
            // $table->decimal('order_discount');
            // $table->decimal('product_tax');
            // // $table->foreignId('order_tax_id')->nullable()->constrained('order_tax')->onDelete('cascade');
            // // $table->decimal('order_tax');
            // $table->decimal('total_tax');
            // $table->decimal('shipping');
            // $table->decimal('grand_total');
            // $table->varchar('sale_status');
            // $table->varchar('payment_status');
            // $table->tinyint('payment_term');
            // $table->timestamp('due_date');
            // $table->int('created_by');
            // $table->int('updated_by');
            // $table->timestamps('updated_at')->nullable();
            // $table->integer('created_by')->nullable();
            // $table->smallint('total_items');
            // $table->tinyint('pos');
            // $table->decimal('paid');
            // // $table->foreignId('product_return_id')->nullable()->constrained('product_returns')->onDelete('cascade');
            // $table->decimal('surcharge');
            // $table->varchar('attachment');
            // $table->varchar('return_sale_ref');
            // // $table->foreignId('sale_id')->nullable()->constrained('sales')->onDelete('cascade');
            // $table->decimal('return_sale_total');
            // $table->decimal('rounding');
            // $table->varchar('suspend_note');
            // $table->tinyint('api');
            // $table->tinyint('shop');
            // $table->foreignId('customer_addresses_id')->nullable()->constrained('customer_addresses')->onDelete('cascade');
            // $table->foreignId('reserve_id')->nullable()->constrained('reserves')->onDelete('cascade');
            // $table->varchar('hash');
            // $table->varchar('manual_payment');
            // $table->varchar('manual_payment');
            // $table->decimal('cgst');
            // $table->decimal('sgst');
            // $table->decimal('igst');
            // $table->varchar('payment_method');
            // $table->boolean('status')->default(1);
            // $table->softDeletes();
            // $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sales');
    }
}
