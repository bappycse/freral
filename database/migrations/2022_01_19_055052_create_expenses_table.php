<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('expense_source');
            $table->string('expense_source_name');
            $table->date('expense_date');
            $table->string('expense_name_code')->nullable();
            $table->integer('expense_quantity')->nullable();
            $table->string('expense_amount')->nullable();
            $table->string('transection_type');
            $table->integer('check_number');
            $table->longText('expense_des')->nullable();
            $table->string('expense_br')->nullable();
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
        Schema::dropIfExists('expenses');
    }
}
