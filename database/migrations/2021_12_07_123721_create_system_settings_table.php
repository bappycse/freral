<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSystemSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('logo')->nullable();
            $table->string('logo2')->nullable();
            $table->string('site_name')->nullable();
            $table->string('language')->nullable();
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses');
            $table->string('accounting_method')->nullable();
            $table->integer('default_currency')->nullable();
            $table->integer('default_tax_rate')->nullable();
            $table->string('rows_per_page')->nullable();
            $table->string('version')->nullable();

            $table->string('shipping_inside')->nullable();
            $table->string('shipping_outside')->nullable();
            $table->string('free_shipping')->nullable();
            $table->timestamps();
        });

        
//   `` int(2) NOT NULL,
//   `` varchar(10) NOT NULL DEFAULT '1.0',
//   `default_tax_rate2` int(11) NOT NULL DEFAULT 0,
//   `dateformat` int(11) NOT NULL,
//   `sales_prefix` varchar(20) DEFAULT NULL,
//   `quote_prefix` varchar(20) DEFAULT NULL,
//   `purchase_prefix` varchar(20) DEFAULT NULL,
//   `transfer_prefix` varchar(20) DEFAULT NULL,
//   `delivery_prefix` varchar(20) DEFAULT NULL,
//   `payment_prefix` varchar(20) DEFAULT NULL,
//   `return_prefix` varchar(20) DEFAULT NULL,
//   `returnp_prefix` varchar(20) DEFAULT NULL,
//   `expense_prefix` varchar(20) DEFAULT NULL,
//   `item_addition` tinyint(1) NOT NULL DEFAULT 0,
//   `theme` varchar(20) NOT NULL,
//   `product_serial` tinyint(4) NOT NULL,
//   `default_discount` int(11) NOT NULL,
//   `product_discount` tinyint(1) NOT NULL DEFAULT 0,
//   `discount_method` tinyint(4) NOT NULL,
//   `tax1` tinyint(4) NOT NULL,
//   `tax2` tinyint(4) NOT NULL,
//   `overselling` tinyint(1) NOT NULL DEFAULT 0,
//   `restrict_user` tinyint(4) NOT NULL DEFAULT 0,
//   `restrict_calendar` tinyint(4) NOT NULL DEFAULT 0,
//   `timezone` varchar(100) DEFAULT NULL,
//   `iwidth` int(11) NOT NULL DEFAULT 0,
//   `iheight` int(11) NOT NULL,
//   `twidth` int(11) NOT NULL,
//   `theight` int(11) NOT NULL,
//   `watermark` tinyint(1) DEFAULT NULL,
//   `reg_ver` tinyint(1) DEFAULT NULL,
//   `allow_reg` tinyint(1) DEFAULT NULL,
//   `reg_notification` tinyint(1) DEFAULT NULL,
//   `auto_reg` tinyint(1) DEFAULT NULL,
//   `protocol` varchar(20) NOT NULL DEFAULT 'mail',
//   `mailpath` varchar(55) DEFAULT '/usr/sbin/sendmail',
//   `smtp_host` varchar(100) DEFAULT NULL,
//   `smtp_user` varchar(100) DEFAULT NULL,
//   `smtp_pass` varchar(255) DEFAULT NULL,
//   `smtp_port` varchar(10) DEFAULT '25',
//   `smtp_crypto` varchar(10) DEFAULT NULL,
//   `corn` datetime DEFAULT NULL,
//   `customer_group` int(11) NOT NULL,
//   `default_email` varchar(100) NOT NULL,
//   `mmode` tinyint(1) NOT NULL,
//   `bc_fix` tinyint(4) NOT NULL DEFAULT 0,
//   `auto_detect_barcode` tinyint(1) NOT NULL DEFAULT 0,
//   `captcha` tinyint(1) NOT NULL DEFAULT 1,
//   `reference_format` tinyint(1) NOT NULL DEFAULT 1,
//   `racks` tinyint(1) DEFAULT 0,
//   `attributes` tinyint(1) NOT NULL DEFAULT 0,
//   `product_expiry` tinyint(1) NOT NULL DEFAULT 0,
//   `decimals` tinyint(2) NOT NULL DEFAULT 2,
//   `qty_decimals` tinyint(2) NOT NULL DEFAULT 2,
//   `decimals_sep` varchar(2) NOT NULL DEFAULT '.',
//   `thousands_sep` varchar(2) NOT NULL DEFAULT ',',
//   `invoice_view` tinyint(1) DEFAULT 0,
//   `default_biller` int(11) DEFAULT NULL,
//   `envato_username` varchar(50) DEFAULT NULL,
//   `purchase_code` varchar(100) DEFAULT NULL,
//   `rtl` tinyint(1) DEFAULT 0,
//   `each_spent` decimal(15,4) DEFAULT NULL,
//   `ca_point` tinyint(4) DEFAULT NULL,
//   `each_sale` decimal(15,4) DEFAULT NULL,
//   `sa_point` tinyint(4) DEFAULT NULL,
//   `update` tinyint(1) DEFAULT 0,
//   `sac` tinyint(1) DEFAULT 0,
//   `display_all_products` tinyint(1) DEFAULT 0,
//   `display_symbol` tinyint(1) DEFAULT NULL,
//   `symbol` varchar(50) DEFAULT NULL,
//   `remove_expired` tinyint(1) DEFAULT 0,
//   `barcode_separator` varchar(2) NOT NULL DEFAULT '-',
//   `set_focus` tinyint(1) NOT NULL DEFAULT 0,
//   `price_group` int(11) DEFAULT NULL,
//   `barcode_img` tinyint(1) NOT NULL DEFAULT 1,
//   `ppayment_prefix` varchar(20) DEFAULT 'POP',
//   `disable_editing` smallint(6) DEFAULT 90,
//   `qa_prefix` varchar(55) DEFAULT NULL,
//   `update_cost` tinyint(1) DEFAULT NULL,
//   `apis` tinyint(1) NOT NULL DEFAULT 0,
//   `state` varchar(100) DEFAULT NULL,
//   `pdf_lib` varchar(20) DEFAULT 'dompdf',
//   `use_code_for_slug` tinyint(1) DEFAULT NULL,
//   `ws_barcode_type` varchar(10) DEFAULT 'weight',
//   `ws_barcode_chars` tinyint(4) DEFAULT NULL,
//   `flag_chars` tinyint(4) DEFAULT NULL,
//   `item_code_start` tinyint(4) DEFAULT NULL,
//   `item_code_chars` tinyint(4) DEFAULT NULL,
//   `price_start` tinyint(4) DEFAULT NULL,
//   `price_chars` tinyint(4) DEFAULT NULL,
//   `price_divide_by` int(11) DEFAULT NULL,
//   `weight_start` tinyint(4) DEFAULT NULL,
//   `weight_chars` tinyint(4) DEFAULT NULL,
//   `weight_divide_by` int(11)
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('system_settings');
    }
}
