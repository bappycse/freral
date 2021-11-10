<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->foreignId('product_size_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_color_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_unit_id')->nullable()->constrained('product_units')->onDelete('cascade');
            $table->boolean('publish')->default(1);
            $table->string('bar_code')->unique()->nullable();
            $table->integer('product_type')->default(1);
            $table->integer('showing_order')->nullable();
            $table->string('sku')->nullable();
            $table->string('name')->nullable();
            $table->string('slug')->nullable();
            $table->string('manual')->nullable();
            $table->string('weight')->nullable();
            $table->string('length')->nullable();
            $table->string('width')->nullable();
            $table->string('height')->nullable();
            $table->string('group_display_type')->nullable();
            $table->dateTime('product_created_date')->nullable();
            $table->dateTime('product_exp_date')->nullable();
            $table->longText('description')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('specifications')->nullable();
            $table->longText('warning')->nullable();
            $table->string('packaging')->nullable();
            $table->integer('tax_rate')->nullable();
            $table->integer('featured')->nullable();
            $table->integer('hsn_code')->nullable();
            $table->integer('views')->nullable();
            $table->integer('hide')->nullable();
            $table->integer('hide_pos')->nullable();
            $table->string('mfr_part_number')->nullable();
            $table->boolean('top_selling')->default(0);
            $table->enum('shipping_type',['flat rate', 'free shipping', 'no free shipping'])->nullable();
            $table->integer('flat_rate_value')->nullable();
            $table->enum('visibility',['CatalogSearch', 'Catalog'])->default('CatalogSearch');
            $table->boolean('stock_avilability')->default(1);
            $table->foreignId('product_availability_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('manufacture_country_id')->nullable()->constrained()->onDelete('cascade');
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
        Schema::dropIfExists('products');

    }
}
