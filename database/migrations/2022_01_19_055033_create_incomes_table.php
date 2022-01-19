<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncomesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->string('income_source');
            $table->string('income_source_name');
            $table->date('income_date');
            $table->string('income_name_code')->nullable();
            $table->integer('income_quantity')->nullable();
            $table->string('income_amount')->nullable();
            $table->string('transection_type');
            $table->integer('check_number');
            $table->longText('income_des')->nullable();
            $table->string('income_br')->nullable();
            $table->string('cre_name')->nullable();
            $table->date('cre_date')->nullable();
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
        Schema::dropIfExists('incomes');
    }
}
