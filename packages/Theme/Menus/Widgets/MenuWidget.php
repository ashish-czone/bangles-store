<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 31/5/18
 * Time: 3:23 PM
 */

namespace Czone\Theme\Menus\Widgets;


use Czone\Theme\Menus\Models\Menu;
use Czone\Theme\Widgets\WidgetContract;

class MenuWidget extends WidgetContract  {
	public function getId() {
		return 'menus::menu_widget';
	}

	public function display($options = [], $position = NULL, $id) {
		$menu = Menu::with(['menuItems' => function($query){
							$query->orderBy('position', 'ASC');
							$query->with(['children' => function($query){
								$query->orderBy('position', 'ASC');
								$query->with(['children' => function($query){
									$query->orderBy('position', 'ASC');
								}]);
							}]);
					}])
				->where('id', $options['menu_id'])
				->firstOrFail();

		try{
			return view('menus::menus.menu_'.$position, compact('options', 'menu', 'position', 'id'));
		}catch (\Exception $exception){
			return view('menus::menus.menu_display', compact('options', 'menu', 'position', 'id'));
		}

	}

	public function validationRules(){
		return ['menu_id' => 'required'];
	}

	public function settingsForm( $edit = false , $options = []) {
		$menus = Menu::with('menuItems')->pluck('title', 'id');
		$fields = [];
		$fields[] = \BsForm::select('options[menu_id]', 'Choose Menu', $menus);
		$fields[] = \BsForm::text('options[classes]', 'CSS Classes (optional)');

		return $fields;
	}

}