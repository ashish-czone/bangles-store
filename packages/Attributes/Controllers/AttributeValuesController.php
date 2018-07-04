<?php

namespace Czone\Attributes\Controllers;

use Czone\Attributes\Models\Attribute;
use Czone\Core\Api\CrudControllerTrait;
use Illuminate\Routing\Controller;

class AttributeValuesController extends Controller
{

    use CrudControllerTrait;


    protected function add(){
        $modelClass = self::getModelClass();
        $model =  app($modelClass);
        $attributes = Attribute::pluck('title', 'id');
        return response()->view($this->getViewNamespace().'.form', ['attributes' => $attributes]);
    }

    protected function edit($modelId)
    {
        $modelClass = self::getModelClass();
        $model = $modelClass::findOrFail($modelId);
        $attributes = Attribute::pluck('title', 'id');
        return response()->view($this->getViewNamespace().'.form', ['attributes' => $attributes, 'model' => $model]);
    }
}