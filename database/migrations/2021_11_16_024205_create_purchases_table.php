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
            // $table->string('reference_no');
            // $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            // $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            // $table->foreignId('order_discount_id')->constrained('')->onDelete('cascade');
            // $table->foreignId('order_tax_id')->constrained('')->onDelete('cascade');
            // $table->foreignId('return_id')->constrained('')->onDelete('cascade');
            // $table->foreignId('purchase_id')->constrained('')->onDelete('cascade');
            // $table->string('note');
            // $table->decimal('total');
            // $table->decimal('product_discount');
            // $table->decimal('total_discount');
            // $table->decimal('product_tax');
            // $table->decimal('order_tax');
            // $table->decimal('total_tax');
            // $table->decimal('product_discount');
            // $table->decimal('shipping');
            // $table->decimal('grand_total');
            // $table->decimal('paid');
            // $table->string('payment_status');
            // $table->string('attachment');
            // $table->tinyInteger('payment_term');
            // $table->current_timestamp('purchase_date');
            // $table->date('due_date');
            // $table->decimal('surcharge');
            // $table->string('return_purchase_ref');
            // $table->decimal('return_purchase_total');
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
        Schema::dropIfExists('purchases');
    }
}
