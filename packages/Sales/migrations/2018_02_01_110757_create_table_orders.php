<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableOrders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            $table->integer('customer_id');
            $table->text('notes')->nullable();
            $table->string('status');
	        $table->float('total_amount')->default(0);
	        $table->float('total_tax_amount')->default(0);
            $table->integer('payment_method_id')->nullable();
	        $table->string('payment_status');
	        $table->string('fulfillment_status');

	        $table->index('customer_id');
            $table->index('status');
            $table->index('payment_method_id');



        });
        DB::statement('ALTER TABLE orders AUTO_INCREMENT = 100000');

        $columns = str_replace('orders.', '', implode(',', \Czone\Sales\Models\Order::$fulltextColumns));
        DB::statement('ALTER TABLE orders ADD FULLTEXT fulltext_index('.$columns.')');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
