<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 15/05/18
 * Time: 11:57 AM
 */
namespace Czone\Core\Media;

use Czone\Theme\ThemeHelper;

class MediaHelper
{

    public static function gallery($items, $galleryId){
        $output = view('media::elements.gallery', compact('items', 'galleryId'));
        $output .= ThemeHelper::enableLightbox();
        return $output;
    }
}