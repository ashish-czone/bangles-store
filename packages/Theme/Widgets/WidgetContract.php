<?php

namespace Czone\Theme\Widgets;

abstract class WidgetContract
{

    abstract public function getId();

    abstract public function display($options = [], $position = NULL, $id);

    abstract public function settingsForm($edit = false, $options = []);

	public function validationRules(){
		return [];
	}
}