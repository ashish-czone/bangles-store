<?php

namespace Czone\Theme\Widgets;

class WidgetsRegistry
{

    public static $widgets;

    public static function addWidget(WidgetContract $widget){
        static::$widgets[$widget->getId()] = $widget;
    }

    public static function getWidget($id):WidgetContract{
        return static::$widgets[$id];
    }

    public static function getWidgets(){
        return static::$widgets;
    }

    public static function getWidgetKeys(){
        return array_keys(static::$widgets);
    }
}