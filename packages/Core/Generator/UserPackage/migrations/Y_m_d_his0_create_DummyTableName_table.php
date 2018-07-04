<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDummyPluralClassNameTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('DummyTableName', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            //$table->string('email', 190)->unique();
            //$table->string('password', 500);
	        $table->string('status', 50);
	        //$table->dateTime('email_verified_at')->nullable();
	        //$table->dateTime('last_logged_in')->nullable();
            //$table->rememberToken();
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
        Schema::dropIfExists('DummyTableName');
    }
}
