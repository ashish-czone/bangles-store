<?php

namespace Czone\Core\Api\Traits;

use Czone\Core\Users\Models\User;

trait HasCreatedBy
{
    public static function bootHasCreatedBy(){
        static::creating(function (\Eloquent $model){
            if (!$model->isDirty(static::CREATED_BY_COLUMN)) {
                $model->{static::CREATED_BY_COLUMN} = \Auth::id();
            }
        });
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}