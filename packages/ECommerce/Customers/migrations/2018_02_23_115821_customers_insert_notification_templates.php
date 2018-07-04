<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CustomersInsertNotificationTemplates extends Migration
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
				  'title' => 'customers::emailConfirmationNotification',
				  'channel' => 'mail',
				  'subject' => 'Registered Successfully Please Confirm your email',
				  'body' => \File::get(__DIR__.'/../views/emails/emailConfirmationNotification.blade.php'),
				  'sender_name' => NULL,
				  'sender_email' => NULL,
			  ],
			  [
				  'title' => 'customers::emailUpdateConfirmationNotification',
				  'channel' => 'mail',
				  'subject' => 'Please Confirm your email',
				  'body' => \File::get(__DIR__.'/../views/emails/emailUpdateConfirmationNotification.blade.php'),
				  'sender_name' => NULL,
				  'sender_email' => NULL,
			  ],
			  [
				  'title' => 'customers::emailConfirmationNotification',
				  'channel' => 'database',
				  'subject' => 'Registered Successfully Please Confirm your email',
				  'body' => \File::get(__DIR__.'/../views/emails/emailConfirmationNotification.blade.php'),
				  'sender_name' => NULL,
				  'sender_email' => NULL,
			  ],
			  [
				  'title' => 'customers::emailUpdateConfirmationNotification',
				  'channel' => 'database',
				  'subject' => 'Please Confirm your email',
				  'body' => \File::get(__DIR__.'/../views/emails/emailUpdateConfirmationNotification.blade.php'),
				  'sender_name' => NULL,
				  'sender_email' => NULL,
			  ],
              [
                  'title' => 'customers::birthdayNotification',
                  'channel' => 'mail',
                  'subject' => 'Happy Birthday',
                  'body' => \File::get(__DIR__.'/../views/emails/birthdayNotification.blade.php'),
                  'sender_name' => NULL,
                  'sender_email' => NULL,
              ],
              [
                  'title' => 'customers::birthdayNotification',
                  'channel' => 'database',
                  'subject' => 'Happy Birthday',
                  'body' => \File::get(__DIR__.'/../views/emails/birthdayNotification.blade.php'),
                  'sender_name' => NULL,
                  'sender_email' => NULL,
              ],

			  [
                  'title' => 'customers::resetPasswordNotification',
                  'channel' => 'mail',
                  'subject' => 'Reset your password',
                  'body' => \File::get(__DIR__.'/../views/emails/resetPasswordNotification.blade.php'),
                  'sender_name' => NULL,
                  'sender_email' => NULL,
              ],

			  [
				  'title' => 'customers::resetPasswordNotification',
				  'channel' => 'database',
				  'subject' => 'Reset your password',
				  'body' => \File::get(__DIR__.'/../views/emails/resetPasswordNotification.blade.php'),
				  'sender_name' => NULL,
				  'sender_email' => NULL,
			  ],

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
		  ->where('title', 'LIKE', 'customers::%')
		  ->delete()
		;
	}
}
