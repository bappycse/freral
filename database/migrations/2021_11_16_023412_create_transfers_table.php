<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransfersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            // $table->string('transfer_no')->unique();
            // $table->foreignId('from_warehouse_id')->nullable()->constrained('warehouses')->onDelete('cascade');
            // $table->foreignId('to_warehouse_id')->nullable()->constrained('warehouses')->onDelete('cascade');
            // $table->text('note')->nullable();
            // $table->text('total')->nullable();
            // $table->text('total_tax')->nullable();
            // $table->text('grand_total')->nullable();
            // $table->decimal('shipping')->nullable();
            // $table->string('attachment')->nullable();
            // $table->decimal('cgst')->nullable();
            // $table->decimal('sgst')->nullable();
            // $table->decimal('igst')->nullable();
            $table->boolean('status')->default(1);
            $table->integer('updated_by')->nullable();
            $table->integer('created_by')->nullable();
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
        Schema::dropIfExists('transfers');
    }
}
