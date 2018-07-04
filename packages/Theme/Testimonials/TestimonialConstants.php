<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 11/6/18
 * Time: 12:45 PM
 */

namespace Czone\Theme\Testimonials;


class TestimonialConstants {

	const PERM_TESTIMONIAL_CREATE = 'testimonials.create';
	const PERM_TESTIMONIAL_UPDATE = 'testimonials.update';
	const PERM_TESTIMONIAL_DELETE = 'testimonials.delete';
	const PERM_TESTIMONIAL_VIEW   = 'testimonials.view';

	public static function getPermissions()
	{
		return [
			self::PERM_TESTIMONIAL_CREATE => 'Create new testimonial',
			self::PERM_TESTIMONIAL_UPDATE => 'Edit testimonial',
			self::PERM_TESTIMONIAL_DELETE => 'Delete testimonial',
			self::PERM_TESTIMONIAL_VIEW   => 'View testimonial'
		];
	}
}