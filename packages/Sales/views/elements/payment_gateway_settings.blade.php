<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 02/07/18
 * Time: 4:56 PM
 */
@foreach(\Czone\Sales\PaymentGatewayCollection::getGateways() as $gateway)
    {{$gateway->getSettingsForm()}}

    @endforeach