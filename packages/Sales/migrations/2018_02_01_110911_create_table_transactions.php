<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableTransactions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            $table->morphs('userable');
            $table->float('amount');
            $table->integer('order_id');
            $table->integer('payment_method_id');
            $table->string('payment_gateway');
            $table->text('raw_data')->nullable();
            $table->string('status', 191);
            $table->string('txn_type', 191);

            $table->index('order_id');
            $table->index('payment_method_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transactions');
    }
}
