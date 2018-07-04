<?php namespace Czone\Sms;

use Czone\Sms\Gateways\ClickatellGateway;
use Czone\Sms\Gateways\CustomGateway;
use Czone\Sms\Gateways\GupshupGateway;
use Czone\Sms\Gateways\LogGateway;
use Czone\Sms\Gateways\MVaayooGateway;
use Czone\Sms\Gateways\SmsAchariyaGateway;
use Czone\Sms\Gateways\SmsCountryGateway;
use Czone\Sms\Gateways\SmsGatewayInterface;
use Czone\Sms\Gateways\SmsLaneGateway;
use Czone\Sms\Gateways\Msg91Gateway;

class Sms {

    protected $gateway;
    protected $view;

    /**
     * @param SmsGatewayInterface $gateway
     * @param SmsViewInterface $view
     */
    function __construct(SmsGatewayInterface $gateway,SmsViewInterface $view)
    {
        $this->gateway = $gateway;
        $this->view = $view;
    }

    public function send($mobile,$view,$params=[]){

        $message = $this->view->getView($view,$params)->render();
        return $this->gateway->sendSms($mobile,$message);
    }

    public function send_raw($mobile,$message){
        return $this->gateway->sendSms($mobile,$message);
    }

    public function gateway($name)
    {
        // Gateways : Log / Clickatell / Gupshup / MVaayoo / SmsAchariya / SmsCountry / SmsLane / Custom
        switch($name)
        {
            case 'Log':
                $this->gateway = new LogGateway();
                break;
            case 'Clickatell':
                $this->gateway = new ClickatellGateway();
                break;
            case 'Gupshup':
                $this->gateway = new GupshupGateway();
                break;
            case 'MVaayoo':
                $this->gateway = new MVaayooGateway();
                break;
            case 'SmsAchariya':
                $this->gateway = new SmsAchariyaGateway();
                break;
            case 'SmsCountry':
                $this->gateway = new SmsCountryGateway();
                break;
            case 'SmsLane':
                $this->gateway = new SmsLaneGateway();
                break;
            case 'msg91':
                $this->gateway = new Msg91Gateway();
                break;
            case 'Custom':
                $this->gateway = new CustomGateway();
                break;
        }
        return $this;
    }
}