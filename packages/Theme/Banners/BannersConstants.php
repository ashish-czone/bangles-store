<?php

namespace Czone\Theme\Banners;


class BannersConstants {

	const   PERM_BANNERS_CREATE  =   'theme_banners.create';
	const   PERM_BANNERS_UPDATE  =   'theme_banners.update';
	const   PERM_BANNERS_DELETE  =   'theme_banners.delete';
	const   PERM_BANNERS_VIEW    =   'theme_banners.view';

	public static function getPermissions()
	{
		return [
			self::PERM_BANNERS_CREATE    =>  'Create new banner',
			self::PERM_BANNERS_UPDATE    =>  'Edit banner',
			self::PERM_BANNERS_DELETE    =>  'Delete banner',
			self::PERM_BANNERS_VIEW      =>  'View banner'
		];
	}
}