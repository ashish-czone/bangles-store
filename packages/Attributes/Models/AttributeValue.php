<?php

namespace Czone\Attributes\Models;

use Czone\ECommerce\Catalog\Models\ProductVariant;

class AttributeValue extends \Eloquent
{

    //id, title, attribute_id

	protected $rules = [
		'title' => 'required|max:1000',
		'attribute' => 'required|numeric'
	];

	protected $adminFillable = ['title'];

	public static function boot(){
	    parent::boot();
        static::deleted(function (\Eloquent $attributeValue){
            $attributeValue->attributeValuesRef->each->delete();
        });
    }

    public function attribute(){
        return $this->belongsTo(Attribute::class);
    }

    public function attributeValuesRef(){
        return $this->hasMany(AttributeValuesRef::class);
    }

    public function variants(){
        return $this->morphedByMany(ProductVariant::class, 'attributable', 'attribute_values_ref');
    }

}