<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 5/4/18
 * Time: 3:21 PM
 */

namespace Czone\Theme\Menus;


class Menus
{
	public static $segments =   [];

	/**
	 * @param $priority int
	 * @param $view string
	 */

	public static function addMenuSegment($priority, $view)
	{
		static::$segments[] =   [
			'priority'    =>  $priority,
			'view'      =>  $view
		];
	}

	public static function getMenuSegments()
	{
		return collect(static::$segments)->sortBy('priority');
	}

	public static function render()
	{
		return view('menus::menus.menu');
	}

}