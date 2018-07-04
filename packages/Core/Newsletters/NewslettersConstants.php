<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 6/4/18
 * Time: 12:02 PM
 */

namespace Czone\Core\Newsletters;


class NewslettersConstants {
	
	const   PERM_NEWSLETTER_TEMPLATES_CREATE      =   'newsletter_templates.create';
	const   PERM_NEWSLETTER_TEMPLATES_UPDATE      =   'newsletter_templates.update';
	const   PERM_NEWSLETTER_TEMPLATES_DELETE      =   'newsletter_templates.delete';
	const   PERM_NEWSLETTER_TEMPLATES_VIEW        =   'newsletter_templates.view';
	
	const   PERM_NEWSLETTER_SUBSCRIBERS_CREATE     =   'newsletter_subscribers.create';
	const   PERM_NEWSLETTER_SUBSCRIBERS_UPDATE     =   'newsletter_subscribers.update';
	const   PERM_NEWSLETTER_SUBSCRIBERS_DELETE     =   'newsletter_subscribers.delete';
	const   PERM_NEWSLETTER_SUBSCRIBERS_VIEW       =   'newsletter_subscribers.view';
	
	const   PERM_NEWSLETTER_QUEUES_CREATE          =    'newsletter_queues.create';
	const   PERM_NEWSLETTER_QUEUES_UPDATE          =    'newsletter_queues.update';
	const   PERM_NEWSLETTER_QUEUES_DELETE          =    'newsletter_queues.delete';
	const   PERM_NEWSLETTER_QUEUES_VIEW            =    'newsletter_queues.view';
	
	public static function getPermissions()
	{
		return [
			self::PERM_NEWSLETTER_TEMPLATES_CREATE   =>  'Create new newsletter templates',
			self::PERM_NEWSLETTER_TEMPLATES_UPDATE   =>  'Edit newsletter templates',
			self::PERM_NEWSLETTER_TEMPLATES_DELETE   =>  'Delete newsletter templates',
			self::PERM_NEWSLETTER_TEMPLATES_VIEW     =>  'View newsletter templates',
			
			self::PERM_NEWSLETTER_SUBSCRIBERS_CREATE  =>  'Create new newsletter subscribers',
			self::PERM_NEWSLETTER_SUBSCRIBERS_UPDATE  =>  'Edit newsletter subscribers',
			self::PERM_NEWSLETTER_SUBSCRIBERS_DELETE  =>  'Delete newsletter subscribers',
			self::PERM_NEWSLETTER_SUBSCRIBERS_VIEW    =>  'View newsletter subscribers',

			self::PERM_NEWSLETTER_QUEUES_CREATE       =>  'Create new newsletter queues',
			self::PERM_NEWSLETTER_QUEUES_UPDATE       =>  'Edit newsletter queues',
			self::PERM_NEWSLETTER_QUEUES_DELETE       =>  'Delete newsletter queues',
			self::PERM_NEWSLETTER_QUEUES_VIEW         =>  'View newsletter queues'
		];
	}
}