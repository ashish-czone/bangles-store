<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 18/6/18
 * Time: 3:00 PM
 */

namespace Czone\Theme\ParallaxBanners\Widgets;


use Czone\Core\Media\Models\Media;
use Czone\Theme\Widgets\WidgetContract;

class ParallaxBannerWidget extends WidgetContract {

	public function getId() {
		return 'theme::parallax_banner_widget';
	}

	public function display( $options = [], $position = null, $id ) {

		$backgroundImage = isset($options['background_image'])?Media::where('id', $options['background_image']['id'])->first()->file:NULL;

		try{
			return view('parallax_banners::parallax_banner_'.$position, compact('backgroundImage', 'options', 'id'));
		}catch (\Exception $exception){
			return view('parallax_banners::parallax_banners.display', compact('backgroundImage', 'options', 'id'));
		}
	}

	public function settingsForm( $edit = false, $options = [] ) {
		$fields = [];

		$fields[] = \BsForm::fileupload('options[background_image]',
			'Background Image',
			$edit && isset($options['background_image'])?Media::find($options['background_image']):null,
			['id' => 'theme-logo-image'],
			route('media.upload', ['guard' => config('auth.defaults.guard')]),
			url(config('auth.defaults.guard').'/media/media/delete'));

		$fields[] = \BsForm::editor('options[text]', 'Text', NULL, ['id' => 'parallax_banner_text']);

		return $fields;
	}

}