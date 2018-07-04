<?php

namespace Czone\Core\Notifications\Models;


class NotificationTemplate extends \Eloquent
{
	protected $table = 'notification_templates';
    protected $fillable = ['title', 'channel', 'subject', 'body', 'sender_email', 'sender_name', 'cc', 'bcc'];

	public function notificationTemplateAttachments()
	{
		return $this->hasMany(NotificationTemplateAttachment::class);
	}

}