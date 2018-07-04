<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 26/2/18
 * Time: 3:46 PM
 */

namespace Czone\Core\Contact;


use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Contact\Models\ContactSubmission;
use Czone\Core\Contact\Policies\ContactPolicy;
use Czone\Core\Contact\Subscribers\NotificationSubscriber;
use Czone\Core\Settings\Settings;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class ContactServiceProvider extends ServiceProvider {

	public function boot()
	{
		$this->loadMigrationsFrom(__DIR__.'/migrations');
		$this->loadViewsFrom(__DIR__.'/views', 'contact');
		$this->loadRoutesFrom(__DIR__.'/routes.php');
		$this->mergeConfigFrom(__DIR__.'/config/contact.php', 'contact');

		\Event::subscribe(NotificationSubscriber::class);

		\Gate::policy(ContactSubmission::class, ContactPolicy::class);

		Relation::morphMap([
			ContactSubmission::class
		]);

		//Settings::addSegment('Contact', 'contact::elements.contact_settings');

		Permissions::register('Contacts', ContactConstants::getPermissions());
	}
}