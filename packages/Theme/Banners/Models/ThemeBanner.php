<?php

namespace Czone\Theme\Banners\Models;

use Czone\Core\Api\BaseModel;
use Czone\Core\Media\Models\Media;
use Czone\Core\Media\Traits\HasMedia;
use Czone\Core\Media\Traits\HasMediaAttributes;

class ThemeBanner extends \Eloquent
{
	use HasMedia;

	protected $table = 'theme_banners';

	protected $attributes = [
	'status' =>  self::STATUS_PUBLISHED
	];

	public $rules = [
		'image'         => 'required',
		'center_text'   => 'max:255',
		'top_text'      => 'max:255',
		'link'          => 'max:1000',
		'link_text'     => 'max:255'
	];

	public static function getStatusOptions()
	{
		return [
			self::STATUS_PUBLISHED    =>  'Published',
			self::STATUS_DRAFT   =>  'Draft'
		];
	}


	protected $fillable = ['status', 'center_text', 'top_text', 'link', 'link_text'];

	/*public function getMediaColumns(): array {
		return [
			'image' => self::MEDIA_TYPE_IMAGE
		];
	}*/
}