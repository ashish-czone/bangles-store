<?php

namespace Czone\Theme\Menus\Models;

class Menu extends \Eloquent {

	protected $rules = [
		'title' =>  'required|max:255'
	];

	protected $fillable = ['title'];

	public function menuItems()
	{
		return $this->hasMany(MenuItem::class)->where('parent_id', 0);
	}
}