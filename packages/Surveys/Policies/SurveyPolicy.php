<?php

namespace Czone\Surveys\Policies;

use Czone\Core\Api\Policies\CrudModelPolicy;

class SurveyPolicy extends CrudModelPolicy
{

    public function report($user, string $modelClass)
    {
        $model = app($modelClass);
        $permission = "{$model->getTable()}.report";
        return $user->hasPermission($permission);
    }
}