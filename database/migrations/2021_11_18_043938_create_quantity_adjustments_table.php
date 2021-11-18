<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuantityAdjustmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quantity_adjustments', function (Blueprint $table) {
            // $table->id();
            // $table->timestamp('date');
            // $table->varcher('reference_no');
            // $table->int('warehouse_id');
            // $table->text('note');
            // $table->varchar('attachment');
            // $table->text('note');
            // $table->int('count_id');
            
            $table->boolean('status')->default(1);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }/**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('quantity_adjustments');
    }
}
