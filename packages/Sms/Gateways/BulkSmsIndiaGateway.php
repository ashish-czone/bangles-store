<?php

namespace Czone\Sms\Gateways;


class BulkSmsIndiaGateway implements SmsGatewayInterface
{

    public function getUrl()
    {
        // TODO: Implement getUrl() method.
    }

    public function sendSms($mobile, $message)
    {
        $this->url = 'https://control.msg91.com/api/sendhttp.php';
        //Sender ID,While using route4 sender id should be 6 characters long.
        $senderId = "LBEYOND";

        //Define route
        $route = "default";
        //Prepare you post parameters
        $postData = array(
            'authkey' => $this->authKey,
            'mobiles' => $mobile,
            'message' => urlencode($message),
            'sender' => $senderId,
            'route' => $route
        );

        // init the resource
        $ch = curl_init();
        curl_setopt_array($ch, array(
            CURLOPT_URL => $this->url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => false,
            CURLOPT_POSTFIELDS => $postData
            //,CURLOPT_FOLLOWLOCATION => true
        ));

        //Ignore SSL certificate verification
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

        //get response
        $output = curl_exec($ch);

        //Print error if any
        if(curl_errno($ch))
        {
            return curl_error($ch);
        }

        curl_close($ch);

        return $output;
    }

    public function sendOtp($mobile, $message)
    {
        $this->sendSms($mobile, $message);
    }

    public function verifyBySendOtp($request)
    {
        // TODO: Implement verifyBySendOtp() method.
    }
}