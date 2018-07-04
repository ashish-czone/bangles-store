<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AlterDummyPluralClassNameAddFulltextIndex extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('DummyTableName', function (Blueprint $table) {
            //Create fulltext index
            DB::statement('ALTER TABLE DummyTableName ADD FULLTEXT fulltext_index(name, status)');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('DummyTableName', function (Blueprint $table) {
            //Create fulltext index
            $table->dropIndex('fulltext_index');
        });
    }
}
