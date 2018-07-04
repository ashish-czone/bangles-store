<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAttributeValuesRefTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('attribute_values_ref', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            $table->string('attribute_value_id');
            $table->integer('attributable_id');
            $table->string('attributable_type', 255);

            $table->index('attribute_value_id');
            $table->index('attributable_id');
            $table->index('attributable_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('attribute_values_ref');
    }
}
