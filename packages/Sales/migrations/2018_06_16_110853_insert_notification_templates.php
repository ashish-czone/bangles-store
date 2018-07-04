<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class InsertNotificationTemplates extends Migration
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
			    'title' => 'sales::invoiceGeneratedNotification',
			    'channel' => 'mail',
			    'subject' => 'Invoice for your {{config("app.name")}} order',
			    'body' => \File::get('czone-tech/packages/Sales/views/emails/invoiceGeneratedNotification.blade.php'),
			    'sender_name' => NULL,
			    'sender_email' => NULL,
			    'notificationTemplateAttachments' => [
			    	[
			    		'title' =>  'Order Invoice',
				        'mime_type' =>  'application/pdf',
					    'view'  =>  'sales::invoice'
				    ]
			    ]
		    ],
		    [
			    'title' => 'sales::orderShippedNotification',
			    'channel' => 'mail',
			    'subject' => 'Order Shipped',
			    'body' => \File::get('czone-tech/packages/Sales/views/emails/orderShippedNotification.blade.php'),
			    'sender_name' => NULL,
			    'sender_email' => NULL,
		    ],
		    [
			    'title' => 'sales::orderShippedNotification',
			    'channel' => 'database',
			    'subject' => 'Order Shipped',
			    'body' => \File::get('czone-tech/packages/Sales/views/emails/orderShippedNotification.blade.php'),
			    'sender_name' => NULL,
			    'sender_email' => NULL,
		    ],
		    [
			    'title' => 'sales::orderCanceledNotification',
			    'channel' => 'mail',
			    'subject' => 'Order Canceled',
			    'body' => \File::get('czone-tech/packages/Sales/views/emails/orderCanceledNotification.blade.php'),
			    'sender_name' => NULL,
			    'sender_email' => NULL,
		    ],
		    [
			    'title' => 'sales::orderCanceledNotification',
			    'channel' => 'database',
			    'subject' => 'Order Canceled',
			    'body' => \File::get('czone-tech/packages/Sales/views/emails/orderCanceledNotification.blade.php'),
			    'sender_name' => NULL,
			    'sender_email' => NULL,
		    ],
		    [
			    'title' => 'sales::orderRefundedNotification',
			    'channel' => 'mail',
			    'subject' => 'Order Refunded',
			    'body' => \File::get('czone-tech/packages/Sales/views/emails/orderRefundedNotification.blade.php'),
			    'sender_name' => NULL,
			    'sender_email' => NULL,
		    ],
		    [
			    'title' => 'sales::orderRefundedNotification',
			    'channel' => 'database',
			    'subject' => 'Order Refunded',
			    'body' => \File::get('czone-tech/packages/Sales/views/emails/orderRefundedNotification.blade.php'),
			    'sender_name' => NULL,
			    'sender_email' => NULL,
		    ],
		    [
			    'title' => 'sales::orderConfirmationAdminNotification',
			    'channel' => 'mail',
			    'subject' => 'Order Placed',
			    'body' => \File::get('czone-tech/packages/Sales/views/emails/orderConfirmationAdminNotification.blade.php'),
			    'sender_name' => NULL,
			    'sender_email' => NULL,
		    ],
		    [
			    'title' => 'sales::orderCanceledAdminNotification',
			    'channel' => 'mail',
			    'subject' => 'Order Canceled',
			    'body' => \File::get('czone-tech/packages/Sales/views/emails/orderCanceledAdminNotification.blade.php'),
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
            ->where('title', 'LIKE', 'sales::%')
            ->delete()
            ;
    }
}
