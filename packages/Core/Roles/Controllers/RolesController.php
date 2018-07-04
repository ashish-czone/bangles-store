<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 11/10/17
 * Time: 5:33 PM
 */

namespace Czone\Core\Roles\Controllers;


use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Czone\Core\Roles\Models\Role;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Http\Request;

class RolesController extends Controller
{
    use CrudControllerTrait;

	private function checkForType()
	{
		/*if(!\Request::input('type'))
		{
			throw new CustomLogicException('Type must be supplied');
		}*/
	}

	protected function add(){

		$this->checkForType();

		$modelClass = self::getModelClass();
		$model =  app($modelClass);
		$schema = $model->getFormSchema($model->getFillable());
		return response()->view($this->getViewNamespace().'.form', ['schema' => $schema, 'type' =>  \Request::input('type')]);
	}


    public function index()
    {
	    $this->checkForType();

        $modelClass = self::getModelClass();
        $results = $modelClass
            ::applyFilters(\Request::input('filters', []))
	        ->orderBy(\Request::input('sortBy', 'id'), \Request::input('sortDir', 'DESC'))
            ->paginate();
        if(\Request::ajax() || \Request::wantsJson()){
            return $results;
        }else{
            $model =  app($modelClass);
            return response()->view($this->getViewNamespace().'.table', ['schema' => [
            	'type' => [
		            'ui:widget' => 'select',
		            'list' => \Czone\Core\Roles\Models\Role::getTypeOptions()
	            ]
            ], 'data' => $results, 'type' =>  \Request::input('type')]);
        }

    }

    protected function edit($modelId)
    {
        $modelClass = self::getModelClass();
        $model = $modelClass::findOrFail($modelId);
	    $model->load(['permissions']);
        return response()->view($this->getViewNamespace().'.form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model]);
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
        $model = app($modelClass)->saveRelated(\Request::all(), ['permissions']);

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
        $model = $model->saveRelated(\Request::all(), ['permissions']);
        if(\Request::ajax()){
            return $model;
        }else{
            return redirect()->back()->with('success', 'Updated');
        }

    }

	protected function showAssign($roleableType, $roleableId)
	{
		$roles = Role::where('type', $roleableType)->get();

		$roleableClass = Relation::getMorphedModel($roleableType);
		$roleable = $roleableClass::with('roleAssociations')->findOrFail($roleableId);

		return view('roles::roles.assign_role', compact('roles', 'roleable'));
	}

	protected function assign($roleableType, $roleableId)
	{
		$roleableClass = Relation::getMorphedModel($roleableType);
		$roleable = $roleableClass::findOrFail($roleableId);
		$roleable->saveRelated(\Request::all(), ['roleAssociations']);

		return redirect()->back()->with('success', 'Updated');
	}
}