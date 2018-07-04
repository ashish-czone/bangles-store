<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 11/6/18
 * Time: 12:56 PM
 */

namespace Czone\Theme\Testimonials\Models;


use Czone\Core\Media\Traits\HasMedia;

class Testimonial extends \Eloquent {

	use HasMedia;

	protected $fillable = ['testimonial_name', 'testimonial_text', 'status'];

	protected $rules = [
		'testimonial_name'  =>  'required|max:190',
		'testimonial_text'  =>  'required|max:65000',
		'status'            =>  'required|max:190'
	];

	protected $attributes = [
		'status'    =>  self::STATUS_PUBLISHED
	];

	public static function getStatusOptions()
	{
		return [
			self::STATUS_PUBLISHED      =>  'Published',
			self::STATUS_DRAFT          =>  'Draft'
		];
	}

}