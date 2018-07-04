<?php
namespace Czone\Sms\Gateways;

use Config;

class NexmoGateway implements SmsGatewayInterface
{

    public function getUrl(){

    }

    public function sendSms($mobile, $message){

        $nexmo = app('Nexmo\Client');
        $nexmo->message()->send([
            'to' => $mobile,
            'from' => Config::get('sms.from'),
            'text' => $message
        ]);
    }

    public function sendOtp($mobile, $message){

        $this->sendSms($mobile, $message);

    }

    public function verifyBySendOtp($request){

    }
}