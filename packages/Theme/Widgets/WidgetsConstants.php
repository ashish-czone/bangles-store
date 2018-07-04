<?php

namespace Czone\Theme\Widgets;

class WidgetsConstants
{
	const PERM_WIDGETS_CREATE    =   'widgets.create';
	const PERM_WIDGETS_UPDATE    =   'widgets.update';
	const PERM_WIDGETS_DELETE    =   'widgets.delete';
	const PERM_WIDGETS_VIEW      =   'widgets.view';

	public static function getPermissions()
	{
		return [
			self::PERM_WIDGETS_CREATE    =>   'Create new widget',
			self::PERM_WIDGETS_UPDATE    =>      'Edit widget',
			self::PERM_WIDGETS_DELETE    =>      'Delete widget',
			self::PERM_WIDGETS_VIEW      =>      'View widget'
		];
	}
}