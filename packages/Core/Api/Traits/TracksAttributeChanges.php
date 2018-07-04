<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 01/11/17
 * Time: 6:03 PM
 */

namespace Czone\Core\Api\Traits;


use Carbon\Carbon;

trait TracksAttributeChanges
{



    public static function bootTracksAttributeChanges(){
        static::saving(function (\Eloquent $model){
            foreach ($model->getTrackedAttributes() as $attribute){
                if($model->isDirty($attribute)){
                    $model->{$attribute."_updated_at"} = Carbon::now();
                    $model->{$attribute."_updated_by"} = \Auth::id();
                }
            }
        });
    }

    abstract public function getTrackedAttributes():array ;
}