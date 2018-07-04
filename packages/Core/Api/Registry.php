<?php
namespace Czone\Core\Api;

class Registry{

    public $data = [];

    /**
     * @var Registry
     */
    static $instance;

    public static function getInstance(){
        if(!self::$instance){
            self::$instance = new Registry();
        }
        return self::$instance;
    }

    public static function get(string $type): array {
        return self::$instance->data[$type];
    }

    public static function add(string $type, $value){
        if(!isset(self::$instance->data[$type])){
            self::$instance->data[$type] = [];
        }
        if(is_array($value))
        {
            self::$instance->data[$type] = $value;
        }
        else{
            self::$instance->data[$type][] = $value;
        }
    }


}