<?php

namespace Czone\Theme\Menus\Controllers;


use App\Http\Controllers\Controller;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Theme\Menus\Models\Menu;
use Czone\Theme\Menus\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemsController extends Controller {

	use CrudControllerTrait;

	protected $casts = [
		'params'    =>  'array'
	];

	public function save()
	{
		/**
		 * @var $model \Eloquent
		 *
		 */

		$request = app(Request::class);
		$rules = [
			'menu_id'    =>  'required|numeric'
		];

		$this->validate($request, $rules);

		$menu = Menu::findOrFail(\Request::input('menu_id'));

		$request = \Request::all();

		if(isset($request['menuItems']))
		{
			$request['menuItems'] = $this->_save($request['menuItems']);
		}


		$menu = $menu->saveRelated($request, ['menuItems.children.children']);

		if(\Request::ajax()){
			return $menu;
		}else{
			return redirect()->back()->with('success', 'Added');
		}
	}

	private function _save($items, $parent = null){
		foreach ($items as $key => $item)
		{
			$item['position'] = $key+1;

			if(isset($item['id']))
			{
				$menuItem = MenuItem::findOrFail($item['id']);

			}else{
				$menuItem = app(MenuItem::class);
			}

			if($parent){
				$menuItem->fill($item);
				$parent->children()->save($menuItem);
			}else{
				$item['parent_id'] = 0;
				$menuItem->fill($item);
				$menuItem->save();
			}
			$items[$key]['id'] = $menuItem->id;

			if(isset($item['children'])){
				$items[$key]['children'] = $this->_save($item['children'], $menuItem);
			}
		}
		return $items;
	}

	protected function add(){
		//$modelClass = self::getModelClass();
		$model =  Menu::with(['menuItems' => function($query){
					$query->select('id', 'title', 'menu_id')->orderBy('position', 'ASC');
					$query->with(['children' => function($query){
						$query->select('id', 'title', 'parent_id')->orderBy('position', 'ASC');
						$query->with(['children' => function($query){
							$query->select('id', 'title', 'parent_id')->orderBy('position', 'ASC');
						}]);
					}]);
			}])
			->select('title', 'id')
			->where('id', \Request::input('menu_id'))->firstOrFail();


		$schema = $model->getFormSchema($model->getFillable());
		$menus  =   Menu::pluck('title', 'id');
		return response()->view($this->getViewNamespace().'.form', ['model' => $model, 'schema' => $schema, 'menus'    =>  $menus]);
	}

	protected function edit($modelId)
	{
		$modelClass = self::getModelClass();
		$model = $modelClass::findOrFail($modelId);
		$menus  =   Menu::with('menuItems')->get();
		return response()->view($this->getViewNamespace().'.form', ['schema' => $model->getFormSchema($model->getFillable()), 'model' => $model, 'menus'    =>  $menus]);
	}
}