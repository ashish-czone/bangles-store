<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 19/09/17
 * Time: 2:38 PM
 */

namespace Czone\Core\Api;


use Czone\Core\Users\Models\User;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;

trait CrudControllerTrait
{

    use ValidatesRequests;

    public static function getModelClass(){
        $modelClass = app('request')->route('modelClass');
        if($modelClass){
            return $modelClass;
        }elseif(isset(self::$_modelClass)){
            return self::$_modelClass;
        }else{
            $class = str_replace('Controllers', 'Models', __CLASS__);
            $class = str_replace('Controller', '', $class);
            return str_singular($class);
        }
    }

    public function __call($name, $arguments)
    {
        $area = Utils::getArea();
        $method = lcfirst(str_replace($area,"", $name));
        if(!method_exists($this, $method)){
            throw new \Exception('Method '.$method.' not found');
        }
        return $this->$method(...$arguments);
    }

    protected function add(){
        $modelClass = self::getModelClass();
        $model =  app($modelClass);
        $schema = $model->getFormSchema($model->getFillable());
        return response()->view($this->getViewNamespace().'.form', ['schema' => $schema]);
    }

    protected function edit($modelId)
    {
        $modelClass = self::getModelClass();
        $model = $modelClass::findOrFail($modelId);
        return response()->view($this->getViewNamespace().'.form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model]);
    }

    protected function index()
    {
        $modelClass = self::getModelClass();
        $results = $modelClass
            ::applyFilters(\Request::input('filters', []))
            ->orderBy(\Request::input('sortBy', 'id'), \Request::input('sortDir', 'DESC'))
            ->paginate();
        if(\Request::ajax() || \Request::wantsJson()){
            return $results;
        }else{
            $model =  app($modelClass);
            return response()->view($this->getViewNamespace().'.table', ['schema' => [], 'data' => $results]);
        }

    }

    protected function own()
    {
        $modelClass = self::getModelClass();
        $results = $modelClass
            ::applyFilters(\Request::input('filters', []))
            ->where('user_id', \Auth::id())
            ;
        //echo $results->toSql();
        return response()->json($results->paginate());
    }

    protected function view(\Eloquent $model)
    {
        return response()->json($model);
    }

    protected function save()
    {
        /**
         * @var $model \Eloquent
         */
        $modelClass = self::getModelClass();
        $model = app($modelClass);
        $model->fill(\Request::all());
        $request = app(Request::class);
        $rules = $model->getValidationRules();
        $this->validate($request, $rules);
        $model = app($modelClass)->saveRelated(\Request::all());

        if(\Request::ajax()){
            return $model;
        }else{
            return redirect()->back()->with('success', 'Added');
        }
    }

    protected function update($model)
    {
        if(!$model instanceof \Eloquent){
            $modelClass = self::getModelClass();
            $model = $modelClass::findOrFail($model);
        }
        $this->validate(app(Request::class), $model->getValidationRules());
        $model = $model->saveRelated(\Request::all());
        if(\Request::ajax()){
            return $model;
        }else{
            return redirect()->back()->with('success', 'Updated');
        }

    }

    protected function delete($model)
    {
        if(!$model instanceof \Eloquent){
            $modelClass = self::getModelClass();
            $model = $modelClass::findOrFail($model);
        }
        $model->delete();
        if(\Request::ajax() || \Request::wantsJson()){
            return $model;
        }else{
            return \Redirect::back()->with('success', 'Record was deleted');
        }
    }

    protected function getViewNamespace():string {
        //return 'crud::';
        return \Request::route('module').'::'.\Request::route('controller');
    }

	protected function suggestions(){
		$modelClass = self::getModelClass();
		$model = app($modelClass);
		$customers = $modelClass
			::whereMatch(
				$modelClass::$fulltextColumns,
				\Request::input('term'),
				'ALL_WORDS'
			)
			->orWhere($model->displayField, 'LIKE', \Request::input('term').'%')
			->limit(10)
			->select('*', $model->displayField.' as value')
			->get()
		;

		return $customers;
	}

    protected function updateStatus($modelId){
        if(!\Request::input('status')){
            throw new \Exception('No \'status\' passed in request');
        }
        $modelClass = self::getModelClass();
        $model = $modelClass::findOrFail($modelId);
        $model->status = \Request::input('status');
        $model->save();
        if(\Request::ajax()){
            return [];
        }else{
            return redirect()->back()->with('success', 'Status updated');
        }
    }
}