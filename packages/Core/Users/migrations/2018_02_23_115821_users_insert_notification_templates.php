<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UsersInsertNotificationTemplates extends Migration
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
				  'title' => 'users::emailConfirmationNotification',
				  'channel' => 'mail',
				  'subject' => 'Registered Successfully Please Confirm your email',
				  'body' => \File::get('czone-tech/packages/Core/Users/views/emails/emailConfirmationNotification.blade.php'),
				  'sender_name' => NULL,
				  'sender_email' => NULL,
			  ],
			  [
				  'title' => 'users::emailUpdateConfirmationNotification',
				  'channel' => 'mail',
				  'subject' => 'Please Confirm your email',
				  'body' => \File::get('czone-tech/packages/Core/Users/views/emails/emailUpdateConfirmationNotification.blade.php'),
				  'sender_name' => NULL,
				  'sender_email' => NULL,
			  ],
			  [
				  'title' => 'users::emailConfirmationNotification',
				  'channel' => 'database',
				  'subject' => 'Registered Successfully Please Confirm your email',
				  'body' => \File::get('czone-tech/packages/Core/Users/views/emails/emailConfirmationNotification.blade.php'),
				  'sender_name' => NULL,
				  'sender_email' => NULL,
			  ],
			  [
				  'title' => 'users::emailUpdateConfirmationNotification',
				  'channel' => 'database',
				  'subject' => 'Please Confirm your email',
				  'body' => \File::get('czone-tech/packages/Core/Users/views/emails/emailUpdateConfirmationNotification.blade.php'),
				  'sender_name' => NULL,
				  'sender_email' => NULL,
			  ],
              [
                  'title' => 'users::birthdayNotification',
                  'channel' => 'mail',
                  'subject' => 'Happy Birthday',
                  'body' => \File::get(__DIR__.'/../views/emails/birthdayNotification.blade.php'),
                  'sender_name' => NULL,
                  'sender_email' => NULL,
              ],
              [
                  'title' => 'users::birthdayNotification',
                  'channel' => 'database',
                  'subject' => 'Happy Birthday',
                  'body' => \File::get(__DIR__.'/../views/emails/birthdayNotification.blade.php'),
                  'sender_name' => NULL,
                  'sender_email' => NULL,
              ],

			  [
                  'title' => 'users::resetPasswordNotification',
                  'channel' => 'mail',
                  'subject' => 'Reset your password',
                  'body' => \File::get(__DIR__.'/../views/emails/resetPasswordNotification.blade.php'),
                  'sender_name' => NULL,
                  'sender_email' => NULL,
              ],
			  [
				  'title' => 'users::resetPasswordNotification',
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
		  ->where('title', 'LIKE', 'users::%')
		  ->delete()
		;
	}
}
