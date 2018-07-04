<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateValidationTokensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('validation_tokens', function (Blueprint $table) {
            $table->increments('id');
            $table->string('token');
            $table->dateTime('token_expiry')->nullable();
            $table->string('purpose', 100);
            $table->nullableMorphs('userable');
            $table->timestamps();

            $table->index('token');
            $table->index('token_expiry');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('validation_tokens');
    }
}
