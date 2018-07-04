<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 21/02/18
 * Time: 1:37 PM
 */

namespace Czone\Theme\Themes;


use Czone\Theme\Widgets\Models\Widget;
use Czone\Theme\Widgets\WidgetsRegistry;

class ThemeHelper
{

    public static function themePosition($position){
        $widgets = Widget::where('theme_position', $position)
            ->where('theme', \Theme::current()->name)
            ->where('published', 1)
            ->orderby('position')
            ->get()
            ;
        return view('themes::themes.widgets-display', compact('widgets'));
    }
}