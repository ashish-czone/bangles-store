<?php

namespace Czone\Theme\Menus\Models;


use Czone\Core\Api\Traits\IsHierarchical;
use Czone\Core\Position\Traits\PositionTrait;

class MenuItem extends \Eloquent {

	use IsHierarchical;

	public $positionGroup = ['parent_id'];

	protected $casts = ['params' => 'array'];

	protected $rules = [
		'title'      =>  'required|max:3000',
		'route'      =>  'required|max:3000',
		'params'     =>  'max:3000',
		'menu_id'    =>  'required|numeric',
		'alt_label'  =>  'max:255',
		'type'       =>  'required|max:255'
	];

	protected $fillable = ['title', 'route', 'params', 'menu_id', 'parent_id', 'alt_label', 'type', 'position'];
	protected $hidden = ['parent_id'];

}