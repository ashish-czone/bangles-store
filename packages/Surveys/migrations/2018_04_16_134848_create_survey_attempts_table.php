<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSurveyAttemptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('survey_attempts', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            $table->morphs('evaluator');
            $table->integer('survey_id');
            $table->nullableMorphs('surveyable');
            $table->string('status');
            $table->date('survey_date');
			$table->dateTime('submitted_at')->nullable();
	        $table->longText('notes')->nullable();
	        $table->nullableMedia();

            $table->index('survey_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('survey_attempts');
    }
}
