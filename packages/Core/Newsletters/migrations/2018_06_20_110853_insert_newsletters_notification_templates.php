<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertNewslettersNotificationTemplates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    	$arr = [
			    [
				    'title' => 'newsletters::confirmSubscribed',
				    'channel' => 'mail',
				    'subject' => 'Thank you for subscribing',
				    'body' => \File::get('czone-tech/packages/Core/Newsletters/views/emails/subscribed.blade.php'),
				    'sender_name' => NULL,
				    'sender_email' => NULL,
			    ]
	    ];

	    foreach ($arr as $template)
	    {
	    	$nt = app(\Czone\Core\Notifications\Models\NotificationTemplate::class);
		    $nt->saveRelated($template, ['notificationTemplateAttachments']);
	    }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('notification_templates')
            ->where('title', 'LIKE', 'newsletters::%')
            ->delete()
            ;
    }
}
