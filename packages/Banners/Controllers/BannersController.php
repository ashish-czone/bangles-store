<?php

namespace Czone\Banners\Controllers;

use Czone\Banners\Models\Banner;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Users\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class BannersController extends Controller
{
    use CrudControllerTrait;

    static $_modelClass = Banner::class;

    public function userGetFormData()
    {
        $model = app(Banner::class);
        return $model->getStatusOptions();
    }

    protected function userOwn()
    {
        $modelClass = self::getModelClass();
        $results = $modelClass
            ::applyFilters(\Request::input('filters', []))
            ->where('user_id', \Auth::id())
            ->orderBy('updated_at', 'desc')
        ;
        //echo $results->toSql();
        return response()->json($results->paginate());
    }

    public function userSave(Request $request)
    {
        /**
         * @var $model \Eloquent
         */
        $data = $request->all();
        $data['user_id'] = \Auth::id();
        $modelClass = self::getModelClass();
        $model = app($modelClass);
        $model->fill($data);
        $rules = $model->getValidationRules();
        $this->validate($request, $rules);
        $model = app($modelClass)->saveRelated($data);

        return response()->json($model);
    }

    protected function userUpdate(\Eloquent $model, Request $request)
    {
        $data = $request->all();
        $data['user_id'] = \Auth::id();
        $model->fill($data);
        $rules = $model->getValidationRules();

        if(!$request->hasFile('image'))
        {
            $rules['image'] = 'required';
        }

        $this->validate($request, $rules);
        $model = $model->saveRelated($data);

        return response()->json($model);
    }


    public function display(){
        $query = User::with('banner')
	        ->hasActiveSubscription('advertisers')
	        ->orderBy(\DB::raw('RAND()'))
            ->limit(3)
        ;
        //echo $query->toSql();
        return $query->get()->pluck('banner');
    }
}