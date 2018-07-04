<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 11/5/18
 * Time: 4:37 PM
 */

namespace Czone\Theme;


class ThemeHelper {

    protected static $lightBoxEnabled = false;

    protected static $cssAnimationsEnabled = false;

	public static function breadcrumbs(array $crumbs = []){
		return view('elements.breadcrumb', ['links' => $crumbs]);
	}

	public static function enableCssAnimations(){
        if(static::$cssAnimationsEnabled){
            return null;
        }
        static::$cssAnimationsEnabled = true;
        $jsIncludes = view()->shared('jsIncludes');

        $jsIncludes['waypoints'] = [
            asset('js/jquery.waypoints.min.js'),
        ];
        view()->share('jsIncludes', $jsIncludes);

        $cssIncludes = view()->shared('cssIncludes');
        $cssIncludes['animate'] = [
            asset('css/animate.min.css'),
        ];
        view()->share('cssIncludes', $cssIncludes);
    }

	public static function enableLightbox(){
	    if(static::$lightBoxEnabled){
	        return null;
        }
	    static::$lightBoxEnabled = true;
        $jsIncludes = view()->shared('jsIncludes');

        $jsIncludes['ekkolightbox'] = [
            asset('js/lightbox/ekko-lightbox.js'),
        ];
        view()->share('jsIncludes', $jsIncludes);

        $cssIncludes = view()->shared('cssIncludes');
        $cssIncludes['ekkolightbox'] = [
            asset('js/lightbox/ekko-lightbox.css'),
        ];
        view()->share('cssIncludes', $cssIncludes);

        return view('theme::elements.lightbox');
	}
}