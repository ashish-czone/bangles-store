<?php

namespace Czone\Theme\Testimonials\Widgets;


use Czone\Theme\Testimonials\Models\Testimonial;
use Czone\Theme\Widgets\WidgetContract;

class TestimonialWidget extends WidgetContract {
	public function getId() {
		return 'testimonials::testimonial_widget';
	}

	public function display( $options = [], $position = null, $id) {

		$testimonials = isset($options['show_image']) && $options['show_image']?Testimonial::with('image')->published()->get():Testimonial::published()->get();

		try{
			return view('testimonials::testimonials.testimonial_'.$position, compact('options', 'testimonials', 'position', 'id'));
		}catch (\Exception $exception){
			return view('testimonials::testimonials.display', compact('options', 'testimonials', 'position', 'id'));
		}
	}

	public function settingsForm( $edit = false , $options = []) {
		$fields = [];

		$fields[] = \BsForm::text('options[items_mobile]', 'Items Mobile');
		$fields[] = \BsForm::text('options[items_desktop]', 'Items Desktop');
		$fields[] = \BsForm::checkbox('options[navigation]', 'Navigation');
		$fields[] = \BsForm::checkbox('options[pagination]', 'Pagination');
		$fields[] = \BsForm::checkbox('options[autoplay]', 'Autoplay');
		$fields[] = \BsForm::checkbox('options[show_image]', 'Show Image');

		return $fields;
	}

}