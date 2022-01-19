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
            $table->string('income_source'); //inco
            $table->integer('income_source_name');
            $table->date('income_date');
            $table->string('income_name');
            $table->integer('income_name_code')->nullable();
            $table->integer('income_quantity')->nullable();
            $table->decimal('income_amount')->nullable();
            $table->string('transection_type');
            $table->string('check_number');
            $table->longText('income_des')->nullable();
            $table->string('income_br')->nullable(); // income brance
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
        Schema::dropIfExists('incomes');
    }
}
