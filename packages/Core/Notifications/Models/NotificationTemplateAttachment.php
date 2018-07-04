<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 15/6/18
 * Time: 5:18 PM
 */

namespace Czone\Core\Notifications\Models;


class NotificationTemplateAttachment extends \Eloquent {

	protected $fillable = ['title', 'mime_type', 'view'];

	public function notificationTemplate()
	{
		return $this->belongsTo(NotificationTemplate::class);
	}
}