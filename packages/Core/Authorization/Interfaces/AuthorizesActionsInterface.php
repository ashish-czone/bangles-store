<?php

namespace Czone\Core\Authorization\Interfaces;

interface AuthorizesActionsInterface
{

    public function hasPermission($permission, ?\Eloquent $resource): bool;
}