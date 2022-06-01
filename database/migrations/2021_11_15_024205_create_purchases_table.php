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
            $table->tinyInteger('payment_status')->default(1)->comment('Due=0, Paid=1, Partial=2');
            $table->tinyInteger('purchase_status')->default(1)->comment('Complete=2, Pending=1');

            $table->integer('total_qty')->nullable();
            $table->integer('total_amount')->nullable();
            $table->decimal('paid')->nullable();
            $table->decimal('due')->nullable();
            $table->date('due_date')->nullable();
            
            $table->integer('process_by')->nullable();
            $table->tinyInteger('status')->default(1)->comment('Return=0, Pending=1, Partial=2, Recived=3');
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
