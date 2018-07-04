<?php namespace Czone\Sms;

use Config;
use Czone\Sms\Gateways\BulkSmsIndiaGateway;
use Czone\Sms\Gateways\SmsGatewayInterface;
use Illuminate\Notifications\ChannelManager;
use Illuminate\Support\ServiceProvider;

class SmsServiceProvider extends ServiceProvider {

    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = false;

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/config/sms.php', 'sms'
        );

        $this->mergeConfigFrom(
            __DIR__.'/config/services.php', 'services'
        );

        $gateway = Config::get('sms.gateway');
        $view    = Config::get('sms.view');
        $this->app->bind('sms', Sms::class);

        $this->app->bind(SmsGatewayInterface::class, BulkSmsIndiaGateway::class);
        $this->app->bind('Czone\Sms\SmsViewInterface','Czone\Sms\Sms'.$view.'View');

        $app = $this->app;
        $this->app->make(ChannelManager::class)->extend('sms', function() use ($app) {
            return $app->make(SmsChannel::class);
        });
    }


    public function boot(){



        $this->publishes([
          //  __DIR__.'/views/sms' => base_path('resources/views/sms'),
            __DIR__.'/config/config.php' => base_path('config/sms.php'),
        ]);
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [

        ];
    }

}
