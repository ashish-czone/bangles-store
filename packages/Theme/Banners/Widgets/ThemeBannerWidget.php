<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 20/2/18
 * Time: 4:21 PM
 */

namespace Czone\Theme\Banners\Widgets;


use Czone\Theme\Banners\Models\ThemeBanner;
use Czone\Theme\Widgets\WidgetContract;

class ThemeBannerWidget extends WidgetContract {

	public function getId() {
		return 'theme::banner_widget';
	}

	public function display($options = [], $position = NULL, $id) {
	    $banners = ThemeBanner::published()->get();
		return view('theme_banners::display', compact('banners', 'options', 'id'));
	}

	public function settingsForm($edit = false, $options = [])
	{

		$fields = [];
		$fields[] = \BsForm::number('options[slide_interval]', 'Slide Interval', $edit?null:2000);
		$fields[] = \BsForm::checkbox('options[autoplay]', 'Auto Play');

		return $fields;
	}

	public function validationRules() {
		return [];
	}


}