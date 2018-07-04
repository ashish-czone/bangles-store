<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertEmailTemplatesToNotificationTemplates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
	    DB::table('notification_templates')
	      ->insert([
		      [
			      'title' => 'contacts::contactFormSubmission',
			      'channel' => 'mail',
			      'subject' => 'Some one contacted you',
			      'body' => \File::get('czone-tech/packages/Core/Contact/views/emails/contactFormSubmissionNotification.blade.php'),
			      'sender_name' => NULL,
			      'sender_email' => NULL,
		      ],
		      [
			      'title' => 'contacts::contactFormSubmission',
			      'channel' => 'database',
			      'subject' => 'Some one contacted you',
			      'body' => \File::get('czone-tech/packages/Core/Contact/views/emails/contactFormSubmissionNotification.blade.php'),
			      'sender_name' => NULL,
			      'sender_email' => NULL,
		      ]

	      ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
	    DB::table('notification_templates')
	      ->where('title', 'LIKE', 'contacts::%')
	      ->delete()
	    ;
    }
}
