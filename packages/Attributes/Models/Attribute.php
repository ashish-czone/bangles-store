<?php

namespace Czone\Attributes\Models;

class Attribute extends \Eloquent
{

    //Fields->id, title

	protected $rules = [
		'title' => 'required|max:190'
	];

	protected $adminFillable =   ['title'];

	protected $unique = [
		'title'
	];

    public static function boot(){
        parent::boot();
        static::deleted(function (Attribute $attribute){
            $attribute->attributeValues->each->delete();
        });
    }

    public function attributeValues(){
        return $this->hasMany(AttributeValue::class);
    }
}