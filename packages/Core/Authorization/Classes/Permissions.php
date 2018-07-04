<?php

namespace Czone\Core\Authorization\Classes;

class Permissions
{

    static $permissions = [];

    public static function register($namespace, array $permissions){
        static::$permissions[$namespace] = $permissions;
    }

    public static function get(){
        return static::$permissions;
    }
}