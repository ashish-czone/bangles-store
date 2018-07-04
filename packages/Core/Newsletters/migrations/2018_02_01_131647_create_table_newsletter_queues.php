<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTableNewsletterQueues extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('newsletter_queues', function (Blueprint $table) {
            $table->increments('id');
            $table->timestamps();
            //subject, body, sender_name, sender_email
            $table->string('subject', 1000);
            $table->text('body');
            $table->string('sender_name', 255);
            $table->string('sender_email', 255);
            $table->date('send_on_date')->nullable();
            $table->tinyInteger('processed')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('newsletter_queues');
    }
}
