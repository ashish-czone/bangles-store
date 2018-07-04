<?php

namespace Czone\Core\Api;


class Module
{
    /**
     * @var string
     */
    private $name;

    /**
     * @var array
     */
    private $events = [];

    /**
     * @var array
     */
    private $actions = [];

    /**
     * @var array
     */
    private $notifications = [];

    /**
     * @var array
     */
    private $permissions;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name)
    {
        $this->name = $name;
    }

    /**
     * @return array
     */
    public function getEvents(): array
    {
        return $this->events;
    }

    /**
     * @param array $events
     */
    public function setEvents(array $events)
    {
        $this->events = $events;
    }

    /**
     * @return array
     */
    public function getActions(): array
    {
        return $this->actions;
    }

    /**
     * @return array
     */
    public function getNotifications(): array
    {
        return $this->notifications;
    }

    /**
     * @param array $events
     */
    public function setNotifications(array $notifications)
    {
        $this->notifications = $notifications;
    }

    public function addNotifications(array $notifications){
        $this->notifications = array_merge($notifications, $this->notifications);
    }
    /**
     * @param array $events
     */
    public function setActions(array $actions)
    {
        $this->actions = $actions;
    }

    /**
     * @return array
     */
    public function getPermissions(): array
    {
        return $this->permissions;
    }

    /**
     * @param array $permissions
     */
    public function setPermissions(array $permissions)
    {
        $this->permissions = $permissions;
    }


}