<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 11/6/18
 * Time: 12:34 PM
 */

namespace Czone\Theme\Testimonials;


use Czone\Core\Authorization\Classes\Permissions;
use Czone\Theme\Testimonials\Models\Testimonial;
use Czone\Theme\Testimonials\Policies\TestimonialPolicy;
use Czone\Theme\Testimonials\Widgets\TestimonialWidget;
use Czone\Theme\Widgets\WidgetsRegistry;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class TestimonialsServiceProvider extends ServiceProvider {

	public function boot()
	{
		Permissions::register('Testimonial', TestimonialConstants::getPermissions());
		\Gate::policy(Testimonial::class, TestimonialPolicy::class);

		$this->loadMigrationsFrom(__DIR__.'/migrations');
		$this->loadViewsFrom(__DIR__.'/views', 'testimonials');
		$this->mergeConfigFrom(__DIR__.'/config/testimonials.php', 'testimonials');

		Relation::morphMap([
			Testimonial::class
		]);

		WidgetsRegistry::addWidget(app(TestimonialWidget::class));
	}

}