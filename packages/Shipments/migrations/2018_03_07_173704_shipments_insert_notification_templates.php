<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ShipmentsInsertNotificationTemplates extends Migration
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
			      'title' => 'shipments::shipmentDeliveredNotification',
			      'channel' => 'mail',
			      'subject' => 'Shipment of your order is delivered',
			      'body' => \File::get('czone-tech/packages/Shipments/views/emails/shipmentDeliveredNotification.blade.php'),
			      'sender_name' => NULL,
			      'sender_email' => NULL,
		      ],
		      [
			      'title' => 'shipments::shipmentDeliveredNotification',
			      'channel' => 'database',
			      'subject' => 'Shipment of your order is delivered',
			      'body' => \File::get('czone-tech/packages/Shipments/views/emails/shipmentDeliveredNotification.blade.php'),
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
	      ->where('title', 'LIKE', 'shipments::%')
	      ->delete()
	    ;
    }
}
