<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 12/12/17
 * Time: 3:13 PM
 */

namespace Czone\Core\Newsletters\Models;


class NewsletterTemplate extends \Eloquent
{
    protected $table = 'newsletter_templates';
    //fields- subject, body, sender_name, sender_email, created_at, send_on_date(date), filters

	protected $rules = [
		'subject'       =>  'required|max:1000',
		'body'          =>  'required|max:10000',
		'sender_name'   =>  'required|max:255',
		'sender_email'  =>  'required|email|max:255',
	];

}