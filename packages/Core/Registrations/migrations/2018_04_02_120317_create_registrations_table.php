<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRegistrationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->increments('id');
	        $table->integer('userable_id');
	        $table->string('userable_type', 255);
	        $table->string('email', 190)->unique();
	        $table->string('password', 255);
	        $table->dateTime('email_verified_at')->nullable();
	        $table->dateTime('last_logged_in')->nullable();
	        $table->rememberToken();
            $table->timestamps();

	        /**
	         *  INDEXES
	         */

	       // $table->unique('email');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('registrations');
    }
}
