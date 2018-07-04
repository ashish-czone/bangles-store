<?php

namespace Czone\Core\Contact\Models;

class ContactSubmission extends \Eloquent
{

	protected $table    =   'contact_submissions';

	protected $fillable =   ['user_id', 'name', 'email', 'purpose', 'body', 'phone'];

	protected $casts    =   [
		'user_id'   =>  'integer'
	];

	const PURPOSE_QUERY =   'query';
	const PURPOSE_SALES =   'sales';
	const PURPOSE_ISSUE =   'issue';

	public static function getPurposeOptions()
	{
		return [
			self::PURPOSE_QUERY =>  'Query',
			self::PURPOSE_SALES =>  'Sales',
			self::PURPOSE_ISSUE =>  'Issue',
		];
	}

	protected $rules = [
		'name'  =>  'required|max:255',
		'email' =>  'required|email|max:255',
		'purpose'=> 'required|max:255',
		'body'  =>  'required|max:10000',
		'phone' => 'required|max:25'
	];

}