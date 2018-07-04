<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 13/06/18
 * Time: 4:45 PM
 */

namespace Czone\Theme;


class ThemeConstants
{

    const PERM_THEME_CONFIGURE    =   'theme.configure';

    public static function getPermissions()
    {
        return [
            self::PERM_THEME_CONFIGURE => 'Configure Theme'
        ];
    }
}