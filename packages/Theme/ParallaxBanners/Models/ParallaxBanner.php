<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 18/6/18
 * Time: 12:48 PM
 */

namespace Czone\Theme\ParallaxBanners\Models;


use Czone\Core\Media\Traits\HasMedia;

class ParallaxBanner extends \Eloquent {

	use HasMedia;

	protected $fillable = ['text'];

	protected $rules = [
		'text'  =>  'required|max:60000'
	];

}