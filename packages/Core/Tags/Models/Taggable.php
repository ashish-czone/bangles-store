<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 28/02/18
 * Time: 2:13 PM
 */

namespace Czone\Core\Tags\Models;


class Taggable extends \Eloquent
{
	protected $casts    =   [
		'tag_id'    =>  'integer'
	];
}