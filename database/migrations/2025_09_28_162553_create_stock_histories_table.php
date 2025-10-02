<?php

use App\Constants\HistoryLogReference;
use App\Constants\HistoryLogStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->enum('reference_type', HistoryLogReference::values())->nullable();
            $table->string('sku');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('warehouse_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('action', HistoryLogReference::values())->nullable();
            $table->integer('old_quantity')->default(0);
            $table->integer('change_quantity')->default(0);
            $table->integer('current_quantity')->default(0);
            $table->integer('old_cost_price')->default(0);
            $table->integer('cost_price')->default(0);
            $table->integer('total_cost')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stock_histories');
    }
}
