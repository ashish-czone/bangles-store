<?php
namespace Czone\Core\Generator\Api;

class Type
{

    const TYPE_INT = 'int';
    const TYPE_FILE = 'file';
    const TYPE_STRING = 'string';
    const TYPE_HTML = 'html';
    const TYPE_TEXT = 'text';
    const TYPE_BOOLEAN = 'boolean';
    const TYPE_FLOAT = 'float';
    const TYPE_DATE = 'date';
    const TYPE_ENUM = 'enum';
    const TYPE_ARRAY = 'array';

    public static function getBlueprintMethod($type){
        if($type == static::TYPE_INT){
            return 'integer';
        }else if($type == static::TYPE_STRING){
            return 'string';
        }else if($type == static::TYPE_HTML){
            return 'text';
        }else if($type == static::TYPE_ARRAY){
            return 'text';
        }
    }

    public static function getFormWidget($type){
        if($type == static::TYPE_INT){
            return 'integer';
        }else if($type == static::TYPE_STRING){
            return 'text';
        }else if($type == static::TYPE_HTML){
            return 'editor';
        }
    }

    public static function getDisplayWidget($type){

    }

    public static function getRule($type){
        if($type == static::TYPE_INT){
            return 'integer';
        }else if($type == static::TYPE_STRING){
            return 'text';
        }else if($type == static::TYPE_HTML){
            return 'editor';
        }
    }

    public static function getLength($type){
        if($type == static::TYPE_INT){
            return 9;
        }else if($type == static::TYPE_STRING){
            return 190;
        }
    }

    public static function getCast($type){
        if($type == static::TYPE_INT){
            return 'integer';
        }else if($type == static::TYPE_STRING){
            return 'text';
        }else if($type == static::TYPE_HTML){
            return 'editor';
        }else if($type == static::TYPE_ARRAY){
            return 'array';
        }
    }
}