<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSurveyAttemptAnswersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('survey_attempt_answers', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            $table->integer('survey_attempt_id');
            $table->integer('survey_question_id');
            $table->integer('question_answer_id')->nullable();

            $table->text('comment')->nullable();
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
