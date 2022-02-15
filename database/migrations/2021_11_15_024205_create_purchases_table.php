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
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->foreignId('biller_id')->constrained('users')->onDelete('cascade');
            
            $table->date('purchase_date')->nullable();
            $table->boolean('purchase_order_publish')->nullable();
            $table->string('reference_no')->nullable();
            
            $table->string('note')->nullable();
            $table->string('attachment')->nullable();
            $table->string('payment_term')->nullable();
            $table->string('payment_gateway')->nullable()->enum('Cash','Bank','Bkash','Nagad','Rocket');
            $table->string('transaction_id')->nullable();
            $table->tinyInteger('payment_status')->default(1)->comment('pending=1, paid=2, partial=3, due=0');

            $table->integer('sub_total')->nullable();
            $table->integer('total_amount')->nullable();
            $table->decimal('paid')->nullable();
            $table->decimal('due')->nullable();
            $table->date('due_date')->nullable();
            
            $table->integer('process_by')->nullable();
            $table->string('return_purchase_ref')->nullable();
            $table->decimal('return_purchase_total')->nullable();
           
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
