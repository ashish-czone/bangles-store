<?php

namespace Czone\Sales\Controllers;

use App\Http\Controllers\Controller;
use Czone\Sales\Controllers\Gateways\PaypalController;
use Czone\Sales\Events\PaymentSuccess;
use Czone\Sales\Models\Order;
use Illuminate\Http\Request;
use PayPal\Exception\PayPalConnectionException;

class PaymentsController extends Controller
{

    public function makePayment(Order $order, Request $request){

        $provider = app(PaypalController::class);
        $result = $provider->postPaymentWithpaypal($order, $request);
        return $result;

    }

    public function success(Request $request){
        $provider = app(PaypalController::class);
	    $type= '';
        try{
            $result = $provider->success($request);
	        $order = $result['order'];
	        $firstItem = $order->items->first();
	        switch($firstItem->orderable_type)
	        {
		        case 'credit_plans':
			        $type = 'credit_plans';
		        	break;
		        case 'listings':
			        $type = 'listings';
			        break;
		        case 'subscription_plans':
		        	$type = $firstItem->orderable->subscription_type;
					$type = 'subscription_plans_'.$type;
			        break;
	        }
        }
        catch (PayPalConnectionException $ex) {
            $result = ["message" => $ex->getData()];
        }
        catch (\Exception $e){
            $result = ['message' => $e->getMessage()];

        }

        return [
            "message"=>$result['message'],
	        "type"  =>  $type,
            "credits"=>\Auth::user()->credits,
            'subscription' => \Auth::user()->getExpiryDate(\Auth::user()->userable_type)
        ];
    }
}