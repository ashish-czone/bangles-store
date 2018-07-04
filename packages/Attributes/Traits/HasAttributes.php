<?php

namespace Czone\Attributes\Traits;

use Czone\Attributes\Models\Attribute;
use Czone\Attributes\Models\AttributeValue;
use Czone\Attributes\Models\AttributeValuesRef;
use Illuminate\Database\Eloquent\Builder;

trait HasAttributes
{

    public function attributeValues(){
        return $this->morphToMany(AttributeValue::class, 'attributable', 'attribute_values_ref');
    }

    public function attributeValuesRef(){
        return $this->morphMany(AttributeValuesRef::class, 'attributable');
    }

    public function scopeApplyAttributeFilter(Builder $builder, array $request){

            $attributes = Attribute::all();
            foreach ($attributes as $attribute){
                if(isset($request[$attribute->title])){
                    $builder->whereHas('attributeValues', function ($query) use($request, $attribute){
                        $values = $request[$attribute->title];
                        $query
                            ->where('attribute_id', $attribute->id)
                            ->whereIn('title', $values);
                    });
                }
            }


    }
}