<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 3/7/18
 * Time: 2:17 PM
 */

namespace Czone\Core\Masters;


class Masters {

	public static $segments =   [];

	/**
	 * @param $title string
	 * @param $url string
	 * @param $match string
	 * @param $permissionAlias string
	 * @return array
	 */
	public static function makeParams($title, $url, $match, $permissionAlias)
	{
		return[
					'title' =>  $title,
					'url'   =>  $url,
					'match' => $match,
					'permissionAlias'    => $permissionAlias
			 ];
	}

	/**
	 * @param $priority int
	 * @param $params array
	 */

	public static function addMasterSegment($priority, $params = [])
	{
		static::$segments[] =   [
			'priority'    =>  $priority,
			'params'      =>  $params
		];
	}

	public static function getMasterSegments()
	{
		return collect(static::$segments)->sortBy('priority');
	}

}