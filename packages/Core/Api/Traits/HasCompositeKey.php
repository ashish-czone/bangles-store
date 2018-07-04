<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 16/10/17
 * Time: 4:06 PM
 */

namespace Czone\Core\Api\Traits;


trait HasCompositeKey
{

	//This trait cannot be used because setting exists to true in saving method will create issues if we want to insert
	//records in model saving method.
    public static function bootHasCompositeKey(){
        static::saving(function (\Eloquent $model){
            if(!$model->exists){
                $columns = $model->getCompositeKeyColumns();
                $query = static::query();
                foreach ($columns as $column){
                    $query->where($column, $model->$column);
                }
                $found = $query->first();
                if($found){
                    $model->{$model->getKeyName()} = $found->getKey();
                    $model->exists = true;
                }
            }

        });
    }

    abstract protected function getCompositeKeyColumns():array ;
}