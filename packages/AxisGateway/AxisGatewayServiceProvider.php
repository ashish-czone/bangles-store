<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 09/06/18
 * Time: 6:42 PM
 */
namespace Czone\AxisGateway;

use Czone\Sales\Interaces\PaymentGatewayInterface;
use Czone\Sales\PaymentGatewayCollection;
use Illuminate\Support\ServiceProvider;

class AxisGatewayServiceProvider extends ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadViewsFrom(__DIR__ . '/views', 'axis');

        $this->mergeConfigFrom(
            __DIR__.'/config/axis_gateway.php', 'axis_gateway'
        );
        $this->loadRoutesFrom(__DIR__ . '/routes.php');

        PaymentGatewayCollection::addGateway('axis', AxisGatewayHelper::class);
    }
}