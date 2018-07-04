<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterTableCustomersAddDefaultAddressIds extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
	    Schema::table('customers', function (Blueprint $table) {
		    $table->integer('default_billing_address_id')->nullable();
		    $table->integer('default_shipping_address_id')->nullable();
	    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
	    Schema::table('customers', function (Blueprint $table) {
		    $table->dropColumn('default_billing_address_id');
		    $table->dropColumn('default_shipping_address_id');
	    });
    }
}
