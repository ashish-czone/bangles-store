<?php

namespace Czone\Theme\Widgets\Controllers;

use Czone\Core\Api\CrudControllerTrait;
use Czone\Theme\Widgets\Models\Widget;
use Czone\Theme\Widgets\WidgetsRegistry;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class WidgetsController extends Controller
{
	use CrudControllerTrait;

	public static $_modelClass = Widget::class;

    public function add(){
        return view('widgets::widgets.form');
    }

    public function updatePosition($widgetId)
    {
        $widget = Widget::findOrFail($widgetId);
    	$widget->position = \Request::input('index');
	    $widget->save();
	    if(\Request::wantsJson() || \Request::ajax()){
	    	return $widget;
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
		$widget = WidgetsRegistry::getWidget(\Request::input('widget'));
		$rules = array_merge($rules, array_dot(['options' => $widget->validationRules()]));
		$this->validate($request, $rules);

		$widget = app(Widget::class);
		$widget->theme = \App::make('igaster.themes')->find(config('themes.customer_theme'))->name;
		$model = $widget->saveRelated(\Request::all());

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

		$rules = $model->getValidationRules();
		$widget = WidgetsRegistry::getWidget(\Request::input('widget'));
		$rules = array_merge($rules, array_dot(['options' => $widget->validationRules()]));
		$this->validate(app(Request::class), $rules);

        $model->theme = \App::make('igaster.themes')->find(config('themes.customer_theme'))->name;

		$model = $model->saveRelated(\Request::all());
		if(\Request::ajax()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Updated');
		}

	}

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::findOrFail($modelId);
		return response()->view($this->getViewNamespace().'.form', ['model' => $model]);
	}


	protected function index()
	{
	    $theme = \App::make('igaster.themes')->find(config('themes.customer_theme'))->name;
		$modelClass = self::getModelClass();
		$widgets = $modelClass
			::applyFilters(\Request::input('filters', []))
            ->where('theme', $theme)
			->orderBy('theme_position')
			->orderBy('position')
			->paginate();
		if(\Request::ajax() || \Request::wantsJson()){
			return $widgets;
		}else{
			$model =  app($modelClass);
			return response()->view($this->getViewNamespace().'.table', ['schema' => [
				'published' => [
					'ui:widget' => 'select',
					'list' => [
						1   =>  'Yes',
						0   =>  'No'
					]
				],
				'widget' => [
					'ui:widget' => 'select',
					'list' => array_combine(array_keys(WidgetsRegistry::getWidgets()), array_keys(WidgetsRegistry::getWidgets()))
				],

				'theme' => [
					'ui:widget' => 'text'
				]
			], 'data' => $widgets]);
		}

	}
}