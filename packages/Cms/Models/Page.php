<?php

namespace Czone\Cms\Models;

use Czone\Core\Api\Traits\HasSlug;

class Page extends \Eloquent
{

	use HasSlug;

	protected $rules = [
		'title' =>  'required|max:240',
		'slug'  =>  'max:255',
		'description'   =>  'max:100000',
		'metafields_title'  =>  'max:255',
		'metafields_description'=> 'max:10000'

	];

	protected $attribute = ['status' => self::STATUS_PUBLISHED];

	protected $fillable =   ['title', 'description', 'metafields_title', 'metafields_description', 'status'];

	public static function getStatusOptions()
	{
		return [
			self::STATUS_PUBLISHED    =>  'Published',
			self::STATUS_DRAFT   =>  'Draft'
		];
	}

}