<?php

namespace Czone\Core\Settings;

class Settings
{

    static $segments = [];

    static $titles = [];

	/**
	 * @param $title string
	 * @param $url string
	 * @param $match string
	 * @param $permissionAlias string
	 * @return array
	 */
	public static function makeParams($title, $url, $match, $permissionAlias): array
	{
		return[
			'title' =>  $title,
			'url'   =>  $url,
			'match' => $match,
			'permissionAlias'    => $permissionAlias
		];
	}

    public static function addSegment($title, $params = []){
        static::$segments[] = [
            'title' => $title,
            'params' => $params
        ];
    }

    public static function getSegments(){

        return collect(static::$segments)->sortBy(function($segment, $key){
            return array_search($segment['title'], static::$titles);
        });
    }

    public static function order(array $titles = []){
        if(!$titles){
            return static::$titles;
        }else{
            static::$titles = $titles;
        }
    }
}