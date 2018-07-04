<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 10/1/18
 * Time: 12:08 PM
 */

namespace Czone\Messages\Scopes;


use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ScopeOnlyPublic implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $builder->where('is_private', false);
    }
}