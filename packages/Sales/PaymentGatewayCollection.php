<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 25/06/18
 * Time: 6:06 PM
 */
namespace Czone\Sales;

use Czone\Sales\Interfaces\PaymentGatewayInterface;

class PaymentGatewayCollection
{

    static $_gateways = [];

    public static function addGateway($gatewayName, $gatewayClass){
        static::$_gateways[$gatewayName] = $gatewayClass;
    }

    /**
     * @return PaymentGatewayInterface[]
     */
    public static function getGateways(){
        return static::$_gateways;
    }

    public static function createGateway($gateway):PaymentGatewayInterface{
        return new static::$_gateways[$gateway];
    }
}