<?php

    namespace Czone\Core\Devices;

    use Czone\Core\Api\NotificationListener;
    use Czone\Core\Devices\Events\DeviceAddedEvent;
    use Czone\Core\Devices\Models\Device;
    use Czone\Core\Devices\Policies\DevicePolicy;
    use Illuminate\Support\ServiceProvider;

    class DeviceServiceProvider extends ServiceProvider
    {
        public function boot()
        {
            $this->loadRoutesFrom(__DIR__.'/routes.php');

            \Gate::policy(Device::class, DevicePolicy::class);

            \Event::listen(DeviceAddedEvent::class, NotificationListener::class);
        }

        public function register()
        {

        }
    }