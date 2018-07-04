<?php namespace Czone\Sms\Gateways;

use Czone\Sms\Gateways\SmsGatewayInterface;
use Config;

class Msg91Gateway implements SmsGatewayInterface {


    protected $url = 'https://sendotp.msg91.com/api';
    public $applicationKey = '';
    public $authKey = '';
    public $countryCode='91';

    function __construct()
    {
        //$this->countryCode = Config::get('sms.countryCode');
        $this->applicationKey = Config::get('sms.msg91.applicationKey');
        $this->authKey = Config::get('sms.msg91.authKey');
    }

    public function getUrl()
    {
        return $this->url;
    }

    public function sendSms($mobile, $message){

        $this->url = 'https://control.msg91.com/api/sendhttp.php';
        //Sender ID,While using route4 sender id should be 6 characters long.
        $senderId = "Living";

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
            CURLOPT_POST => true,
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

    public function sendOtp($mobile, $message){
        //call generateOTP API
        $response  = $this->callGenerateAPI($mobile);
        $response = json_decode($response,true);
        if($response["status"] == "error"){
            //customize this as per your framework
            $resp['message'] =  $response["response"]["code"];
            return json_encode($resp);
        }
        //save the OTP on your server
        if($this->saveOTP($response["response"]["oneTimePassword"])){
            $resp['message'] = "OTP SENT SUCCESSFULLY";
            return json_encode($resp);
        }
    }

    public function callGenerateAPI($mobile) {
        $data = array("countryCode" => $this->countryCode, "mobileNumber" => $mobile,"getGeneratedOTP" => true);
        $data_string = json_encode($data);
        $ch = curl_init($this->url.'/generateOTP');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_AUTOREFERER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data_string),
            'application-Key: ' . $this->applicationKey
        ));
        $result = curl_exec($ch);
        curl_close($ch);
        return $result;
    }
    public function saveOTP($OTP){
        //save OTP to your session
        $_SESSION["oneTimePassword"] = $OTP;
        // OR save the OTP to your database
        //connect db and save it to a table
        return true;
    }

    public function verifyOTP($request){
        //This is the sudo logic you have to customize it as needed.
        //your verify logic here
        if($request["oneTimePassword"] == $_SESSION["oneTimePassword"]){
            $resp['message'] = "NUMBER VERIFIED SUCCESSFULLY";

        }
        else{
            $resp['message'] =  "OTP INVALID";

        }
        return json_encode($resp);
        // OR get the OTP from your db and check against the OTP from client
    }

    public function verifyBySendOtp($request)
    {
        $data = array("countryCode" => $this->countryCode, "mobileNumber" => $request['mobileNumber'], "oneTimePassword" => $request['oneTimePassword']);
        $data_string = json_encode($data);
        $ch = curl_init($this->url . '/verifyOTP');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_AUTOREFERER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array(
            'Content-Type: application/json',
            'Content-Length: ' . strlen($data_string),
            'application-Key: '. $this->applicationKey
        ));
        $result = curl_exec($ch);
        curl_close($ch);
        $response = json_decode($result, true);
        if ($response["status"] == "error") {
            //customize this as per your framework
            $resp['message'] =  $response["response"]["code"];

        } else {
            $resp['message'] =  "NUMBER VERIFIED SUCCESSFULLY";
        }
        return json_encode($resp);
    }

}