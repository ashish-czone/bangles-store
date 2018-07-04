<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 18/6/18
 * Time: 6:15 PM
 */

namespace Czone\Cms\Models;


use Czone\Core\Media\Traits\HasMedia;
use Czone\Core\Position\Traits\PositionTrait;

class Content extends \Eloquent {

	use HasMedia, PositionTrait;

	protected $fillable = ['type', 'title', 'sub_title', 'description', 'link', 'position', 'status'];

	protected $rules = [
		'type'          =>  'required|max:190',
		'title'         =>  'required|max:190',
		'sub_title'     =>  'max:190',
		'description'   =>  'max:60000',
		'link'          =>  'max:60000'
	];

	protected $attribute = ['status' => self::STATUS_PUBLISHED];

	public function contentType()
	{
		return $this->belongsTo(ContentType::class, 'type');
	}

	public static function getStatusOptions()
	{
		return [
			self::STATUS_PUBLISHED    =>  'Published',
			self::STATUS_DRAFT   =>  'Draft'
		];
	}


}