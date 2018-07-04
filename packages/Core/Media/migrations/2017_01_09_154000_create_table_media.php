<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

class CreateTableMedia extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('media', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            $table->nullableMorphs('uploadable');
            $table->string('collection')->nullable();
            $table->string('type')->nullable();
            $table->string('file');
            $table->string('file_size')->nullable();
            $table->text('file_thumbnails')->nullable();
            $table->string('file_metadata')->nullable();
	        $table->string('alt')->nullable();
	        $table->smallInteger('position')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('media');
    }
}
