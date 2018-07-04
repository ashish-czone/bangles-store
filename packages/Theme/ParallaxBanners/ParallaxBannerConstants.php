<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 18/6/18
 * Time: 2:15 PM
 */

namespace Czone\Theme\ParallaxBanners;


class ParallaxBannerConstants {

		const PERM_PARALLAX_BANNERS_VIEW = 'parallax_banners.view';
		const PERM_PARALLAX_BANNERS_CREATE = 'parallax_banners.create';
		const PERM_PARALLAX_BANNERS_UPDATE = 'parallax_banners.update';
		const PERM_PARALLAX_BANNERS_DELETE = 'parallax_banners.delete';

	public static function getPermissions()
	{
		return [
			self::PERM_PARALLAX_BANNERS_CREATE => 'Create new parallax banner',
			self::PERM_PARALLAX_BANNERS_UPDATE => 'Edit parallax banner',
			self::PERM_PARALLAX_BANNERS_DELETE => 'Delete parallax banner',
			self::PERM_PARALLAX_BANNERS_VIEW    =>  'View parallax banner'
		];
	}
}