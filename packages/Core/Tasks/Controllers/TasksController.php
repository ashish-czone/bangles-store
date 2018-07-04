<?php

namespace Czone\Core\Tasks\Controllers;


use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Tasks\Models\Task;
use Illuminate\Http\Request;

class TasksController
{
    use CrudControllerTrait;

	public static $_modelClass = Task::class;

	protected function getViewNamespace():string {
		//return 'crud::';
		return 'tasks::tasks';
	}

	private function manageAssignees($task_id = null, $data = [])
	{
		if(isset($data['assignees']))
		{
			foreach ($data['assignees'] as $key => $assignee)
			{
				$data['assignees'][$key] = [
					'user_id'   =>  $assignee
				];

				if($task_id)
				{
					$data['assignees'][$key]['task_id'] =  $task_id;
				}

			}
		}

		return $data;
	}

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::with('assignees')->findOrFail($modelId);
		return response()->view($this->getViewNamespace().'.form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model]);
	}


	protected function update($model)
	{
		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}
		$this->validate(app(Request::class), $model->getValidationRules());
		$data = \Request::all();
		$data = $this->manageAssignees($model->getKey(), $data);

		$model = $model->saveRelated($data, ['assignees']);

		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Updated');
		}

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

		$data = \Request::all();

		$data = $this->manageAssignees($data);

		$model = app($modelClass)->saveRelated($data, ['assignees']);

		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Added');
		}
	}

	protected function index()
	{
		$modelClass = self::getModelClass();
		\Request::merge([
		    'sortBy' => 'priority',
            'sortDir' => 'DESC'
        ]);
		$results = $modelClass
			::applyFilters(\Request::input('filters', []))
            ->orderBy(\Request::input('sortBy'), \Request::input('sortDir'))
			->paginate();
		if(\Request::ajax() || \Request::wantsJson()){
			return $results;
		}else{
			$model =  app($modelClass);
			return response()->view($this->getViewNamespace().'.table', ['schema' => [
				'title' =>  [
					'ui:widget' =>  'text'
				],
                'priority' => [
                    'ui:widget' => 'select',
                    'list' => app(Task::class)->getPriorityOptions()
                ],
                'status' => [
                    'ui:widget' => 'select',
                    'list' => app(Task::class)->getStatusOptions()
                ],
                'created_at' => [
                    'ui:widget' => 'date'
                ]
			], 'data' => $results]);
		}

	}

}