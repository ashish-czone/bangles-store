<?php

namespace Czone\Core\Tags\Controllers;

use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Tags\Models\Tag;
use Illuminate\Routing\Controller;

class TagsController extends Controller
{
	use CrudControllerTrait;

    public function suggestions(){
        $tags = Tag
            ::where('title', 'LIKE', \Request::input('term').'%')
            ->limit(10)
            ->select('title as value', 'title as label')
            ->get()
        ;

        return $tags;
    }

	protected function getViewNamespace():string {
		//return 'crud::';
		return 'tags::tags';
	}

	protected function index()
	{
		$modelClass = self::getModelClass();
		$results = $modelClass
			::applyFilters(\Request::input('filters', []))
			->paginate();
		if(\Request::ajax() || \Request::wantsJson()){
			return $results;
		}else{
			$model =  app($modelClass);
			return response()->view($this->getViewNamespace().'.table', ['schema' => [
				'title' =>  [
					'ui:widget' =>  'text'
				],
				'slug' =>  [
					'ui:widget' =>  'text'
				],
				'type' =>  [
					'ui:widget' =>  'text'
				]
			], 'data' => $results]);
		}

	}


}