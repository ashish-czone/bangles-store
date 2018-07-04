<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertPaymentMethods extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
	    DB::table('payment_methods')
	      ->insert([
		      ['title' => 'Cash On Delivery (COD)','status' => \Czone\Sales\Models\PaymentMethod::STATUS_PUBLISHED, 'process_payment' => 0],
		      ['title' => 'Bank Transfer','status' => \Czone\Sales\Models\PaymentMethod::STATUS_PUBLISHED, 'process_payment' => 1]
	      ]);

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
	    DB::table('payment_methods')
	      ->where('title', 'Cash On Delivery (COD)')
	      ->orWhere('title', 'Bank Transfer')
	      ->delete()
	    ;
    }
}
