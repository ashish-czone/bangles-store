<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 19/01/18
 * Time: 1:39 PM
 */

namespace Czone\Core\Api\Traits;


trait HasSlug
{

    protected $slugSeparator = '_';

    public static function bootHasSlug(){
        static::saving(function (\Eloquent $model){
        	if(!$model->slug){
		        $model->slug = str_slug($model->{$model->displayField}, $model->slugSeparator);
	        }

        });
    }
}