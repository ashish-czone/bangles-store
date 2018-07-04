<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableOrderAddresses extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_addresses', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            $table->string('address1', 1000);
            $table->string('address2', 1000)->nullable();
            $table->string('city', 1000);
            $table->string('state', 1000);
            $table->string('country_code', 2);
            $table->string('zip', 255);
            $table->integer('order_id');
            $table->string('address_type', 255);

            $table->index('order_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_addresses');
    }
}
