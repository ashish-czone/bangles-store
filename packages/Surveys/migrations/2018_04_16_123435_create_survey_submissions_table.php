<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSurveySubmissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('survey_submissions', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            $table->integer('survey_attempt_answer_id');
            $table->string('category');
            $table->string('question', 1000);
            $table->string('answer', 1000);
            $table->float('score');
            $table->text('comment')->nullable();

            $table->integer('category_position');
            $table->integer('question_position');

            //$table->integer('survey_question_id');
            //$table->integer('question_answer_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('survey_attempt_answers');
    }
}
