<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 29/01/18
 * Time: 11:25 AM
 */

namespace Czone\Attributes\Models;


class AttributeValuesRef extends \Eloquent
{

    protected $table = 'attribute_values_ref';
    //id, attribute_value_id, attributable_id, attributable_type

    public function attributeValue(){
        return $this->belongsTo(AttributeValue::class);
    }
}