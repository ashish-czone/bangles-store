<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 18/6/18
 * Time: 6:42 PM
 */

namespace Czone\Cms\Models;


class ContentType extends \Eloquent {

	protected $fillable = ['title'];

	protected $rules = ['title' =>  'required|max:190'];
}