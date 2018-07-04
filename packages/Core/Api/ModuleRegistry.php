<?php
namespace Czone\Core\Api;

class ModuleRegistry{

    /**
     * @var Module[]
     */
    public $modules = [];

    /**
     * @var ModuleRegistry
     */
    static $instance;

    public static function getInstance(){
        if(!self::$instance){
            self::$instance = new ModuleRegistry();
        }
        return self::$instance;
    }

    /**
     * @return Module[]
     */
    public static function getModules(): array {
        return self::$instance->modules;
    }

    public static function getModule(string $module):Module{
        return self::$instance->modules[$module];
    }

    public static function addModule(string $name, Module $module){
        self::$instance->modules[$name] = $module;
    }

    public static function getEvents(): array {
        $events = array();

        foreach (self::$instance->modules as $module){
            $events[$module->getName()] = $module->getEvents();
        }
        return $events;
    }

    public static function getActions(): array {
        $actions = array();

        foreach (self::$instance->modules as $module){
            $actions[$module->getName()] = $module->getActions();
        }
        return $actions;
    }

    public static function getNotifications(): array {
        $notifications = array();

        foreach (self::$instance->modules as $module){
            $notifications[$module->getName()] = $module->getActions();
        }
        return $notifications;
    }
}