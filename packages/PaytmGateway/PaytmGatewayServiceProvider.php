<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 09/06/18
 * Time: 6:42 PM
 */
namespace Czone\PaytmGateway;

use Czone\Sales\PaymentGatewayCollection;
use Illuminate\Support\ServiceProvider;

class PaytmGatewayServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->mergeConfigFrom(
            __DIR__.'/config/paytm_gateway.php', 'paytm_gateway'
        );
        $this->loadRoutesFrom(__DIR__ . '/routes.php');
	    $this->loadViewsFrom(__DIR__.'/views', 'paytm');
        PaymentGatewayCollection::addGateway('paytm', PaytmGatewayHelper::class);
    }
}