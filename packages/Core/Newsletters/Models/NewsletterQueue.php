<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 01/02/18
 * Time: 6:43 PM
 */

namespace Czone\Core\Newsletters\Models;


class NewsletterQueue extends \Eloquent
{
	protected $fillable = ['subject', 'body', 'sender_name', 'sender_email', 'send_on_date'];

	protected $attributes = ['processed' => 0, 'send_on_date' => NULL];

	protected $rules = [
		'body'              =>  'required',
		'sender_email'      =>  'required|email|max:255',
		'subject'           =>  'required|max:255',
		'sender_name'       =>  'required|max:255'
	];
}