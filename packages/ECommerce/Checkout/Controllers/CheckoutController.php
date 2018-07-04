<?php

namespace Czone\ECommerce\Checkout\Controllers;

use Czone\AxisGateway\AxisGatewayHelper;
use Czone\Core\Addresses\Models\Address;
use Czone\Core\Api\Exceptions\CustomLogicException;
use Czone\Core\Countries\Models\Country;
use Czone\ECommerce\Cart\Models\Cart;
use Czone\ECommerce\Catalog\Models\Product;
use Czone\ECommerce\Catalog\Models\ProductVariant;
use Czone\PaytmGateway\PaytmGatewayHelper;
use Czone\Sales\Models\Invoice;
use Czone\Sales\Models\Order;
use Czone\Sales\Models\OrderAddress;
use Czone\Sales\Models\PaymentMethod;
use Czone\Sales\Models\Transaction;
use Czone\Sales\PaymentGatewayCollection;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CheckoutController extends Controller
{
	public function init()
	{
		$key = uniqid();

		return \Auth::guard('customer')->check() ? redirect()->route('checkout.onepage', $key) : view('customers::auth.login_register', compact('key'));
	}

	public function onePage($key)
	{
		$billingAddresses = Address::where('userable_id', \Auth::id())
		                           ->where('userable_type', \Auth::user()->getTable())
		                           ->where('address_type', OrderAddress::ADDRESS_TYPE_BILLING)
		                           ->get()
		                           ->keyBy('id');

		$shippingAddresses = Address::where('userable_id', \Auth::id())
		                            ->where('userable_type', \Auth::user()->getTable())
		                            ->where('address_type', OrderAddress::ADDRESS_TYPE_SHIPPING)
		                            ->get()
		                            ->keyBy('id');

		$addresses = Address::where('userable_id', \Auth::id())
		                    ->where('userable_type', \Auth::user()->getTable())
		                    ->get()
		                    ->keyBy('id');

		$countries = Country::select('country_code', 'title')
		                    ->get();

		$paymentMethods = PaymentMethod::published()->get();

		return response()->view('checkout::single_step_checkout', compact('countries', 'shippingAddresses', 'billingAddresses', 'paymentMethods', 'addresses'));
	}

	public function onePagePost($key, Request $request)
	{
		\Session::put($key, array_merge(\Session::get($key, []), $request->all()));


		$rules = [
			'shippingAddress.address1'      =>  'required',
			'shippingAddress.city'          =>  'required',
			'shippingAddress.state'         =>  'required',
			'shippingAddress.country_code'  =>  'required',
			'shippingAddress.zip'           =>  'required',

			'payment_method_id'             =>  'required',
			'billing_address'               =>  'required'
		];

		if($request->input('billing_address')=='different')
		{
			$rules = array_merge([
				'billingAddress.address1'      =>  'required',
				'billingAddress.city'          =>  'required',
				'billingAddress.state'         =>  'required',
				'billingAddress.country_code'  =>  'required',
				'billingAddress.zip'           =>  'required'
			], $rules);
		}

		$this->validate($request, $rules);

		$order = $this->createOrder(\Session::get($key));
		//Clean up session
		\Session::remove($key);

		$order = Order::findOrFail($order->id);

        //Create a new transaction
        $transaction = app(\Czone\Sales\Models\Transaction::class);
        $transaction->order_id = $order->id;
        $transaction->userable_id = \Auth::id();
        $transaction->userable_type = \Auth::user()->getTable();
        $transaction->status = \Czone\Sales\Models\Transaction::STATUS_PENDING;
        $transaction->payment_gateway = 'axis_gateway';
        $transaction->amount = $order->total_amount;
        $transaction->save();

        AxisGatewayHelper::processPayment($transaction, route('checkout.returnUrl'));
        //PaytmGatewayHelper::processPayment($transaction, route('checkout.returnUrl'));


	}


    public function stepShippingAddress($key){
    	// step-1
	    $addresses = Address::where('userable_id', \Auth::id())
                        ->where('userable_type', \Auth::user()->getTable())
		                ->get()
	                    ->keyBy('id');

	    $countries = Country::select('country_code', 'title')
	                    ->get();

		return response()->view('checkout::shipping_address', compact('countries', 'addresses'));
    }


    public function stepShippingAddressPost($key, Request $request)
    {
	    // step-1
    	$rules['shippingAddress'] = app(Address::class)->getRules();

	    $this->validate($request, array_dot($rules));

	    \Session::put($key, array_merge(\Session::get($key, []), $request->all()));

	    if(\Request::ajax() || \Request::wantsJson()){
	    	return response()->json(true);
	    }else{
		    return redirect()->route('checkout.step2', $key);
	    }
    }

    public function stepBillingAddress($key, Request $request)
    {
    	//step-2
    }

    public function stepBillingAddressPost($key, Request $request)
    {
	    //step-2
	    $rules['billingAddress'] = app(Address::class)->getRules();

	    $newRules = array_merge(array_dot($rules), [
		    'billing_address'              =>  'required',
	    ]);

	    $this->validate($request, $newRules);

	    \Session::put($key, array_merge(\Session::get($key, []), $request->all()));

	    //$sessionData = \Session::get($key);

	    if(\Request::ajax() || \Request::wantsJson()){
		    return response()->json(true);
	    }else{
		    return redirect()->route('checkout.step3', $key);
	    }

    }

    public function stepPaymentMethod($key, Request $request){
			// step-3

	    $addresses = Address::where('userable_id', \Auth::id())
                            ->where('userable_type', \Auth::user()->getTable())
	                        ->get()
	                        ->keyBy('id');

	    $paymentMethods = PaymentMethod::published()->get();

	    $countries = Country::select('country_code', 'title')
	                        ->get();

	    return response()->view('checkout::payment_selection', compact('paymentMethods', 'countries', 'addresses'));
    }

    public function stepPaymentMethodPost($key, Request $request){
			// step-3

	    $this->validate($request, ['payment_method_id' =>  'required']);

	    $paymentMethod = PaymentMethod::with('paymentMethodProcessors')->findOrFail($request->input('payment_method_id'));

        \Session::put($key, array_merge(\Session::get($key, []), $request->all()));

	    $sessionData = \Session::get($key);

	    //Payment is successful
	    $order = $this->createOrder(\Session::get($key));
        //Clean up session
        \Session::remove($key);

		$order = Order::findOrFail($order->id);

        //Create a new transaction
        $transaction = app(\Czone\Sales\Models\Transaction::class);
        $transaction->order_id = $order->id;
        $transaction->userable_id = \Auth::id();
        $transaction->userable_type = \Auth::user()->getTable();
        $transaction->status = \Czone\Sales\Models\Transaction::STATUS_PENDING;
        $transaction->payment_gateway = $paymentMethod->paymentMethodProcessors->isNotEmpty()?$paymentMethod->paymentMethodProcessors[0]->processor:'';
	    $transaction->payment_method_id = $request->input('payment_method_id');
        $transaction->amount = ($order->total_amount+$order->total_tax_amount);
        $transaction->save();


        if($paymentMethod->process_payment){
            $gateway = PaymentGatewayCollection::createGateway($transaction->payment_gateway);
            $gateway->processPayment($transaction, route('checkout.returnUrl', ['transaction' => $transaction->id]));
        }else{
            $invoice = app(Invoice::class);
            $invoice->order_id = $order->id;
            $invoice->save();
            return redirect()->route('checkout.success')->with('order_id', $transaction->order->id);
        }

    }


    public function returnUrl(Transaction $transaction){
        $gateway = PaymentGatewayCollection::createGateway($transaction->payment_gateway);
        $response = $gateway->receiveResponse();
        if(!isset($response['error'])){
            \Event::fire(new \Czone\Sales\Events\PaymentSuccess($transaction, $response['data']));
        }
        return redirect()->route('checkout.success')->with('order_id', $transaction->order->id)->with('payment_error', isset($response['error'])?$response['error']: null);
    }

    public function success()
    {
        $orderId = \Session::get('order_id');
        $order = Order::with('items')->findOrFail($orderId);
        return view('checkout::checkout_success', compact('order'));
    }

    protected function createOrder($request){

        //Create order items from cart
        $cart = Cart::currentcart()->with(['cartItems' => function($query){
            $query->with('cartable');
        }])->first();

	    if(!$cart || $cart->cartItems->isEmpty()){
		    throw new CustomLogicException('There are no items in your cart');
	    }

        $items = [];
        foreach ($cart->cartItems as $item)
        {
	        $tax = 0.0;
	        if($item->cartable->taxClass && $item->cartable->taxClass->taxRules)
	        {
		        foreach($item->cartable->taxClass->taxRules as $rule)
		        {
			        $tax += calculateTax($item->cartable->price, $item->quantity, $rule->rate);
		        }
	        }


            $items[] = [
                'orderable_id'      => $item->cartable_id,
                'orderable_type'    => $item->cartable_type,
	            'title'             => $item->cartable->title,
	            'sku'               => $item->cartable->sku,
                'price'             => $item->cartable->price,
                'quantity'          => $item->quantity,
	            'tax_amount'        => $tax
            ];
        }

        $request['items'] = $items;

        $order = app(Order::class);
        $order->customer_id = \Auth::id();
        $order->status = Order::STATUS_PLACED;
	    $order->notes = $request['notes'];

	    // if country is india then use value of state india dropdown

	    if($request['shippingAddress']['country_code']=="IN")
	    {
		    $request['shippingAddress']['state'] = $request['shippingAddress']['state_india'];
	    }
	    if($request['billingAddress']['country_code']=="IN")
	    {
		    $request['billingAddress']['state'] = $request['billingAddress']['state_india'];
	    }

        $request['shippingAddress']['address_type'] = OrderAddress::ADDRESS_TYPE_SHIPPING;

        if($request['billing_address'] == 'as_shipping'){
            $request['billingAddress'] = $request['shippingAddress'];
        }
        $request['billingAddress']['address_type'] = OrderAddress::ADDRESS_TYPE_BILLING;


        $order->saveRelated($request, ['items', 'shippingAddress', 'billingAddress']);


	    //Create addresses in user's address book if needed
	    $billingAddress = Address::firstOrCreate(array_merge([
	        'userable_id' => \Auth::id(),
            'userable_type' => \Auth::user()->getTable()
        ], array_except($request['billingAddress'], ['state_india'])));

	    $shippingAddress = Address::firstOrCreate(array_merge([
            'userable_id' => \Auth::id(),
            'userable_type' => \Auth::user()->getTable()
        ], array_except($request['shippingAddress'], ['state_india'])));

	    //Set user's default shipping and billing address
	    $user = \Auth::user();
	    //if default address is not set then set it
	    if(!$user->default_billing_address)
	    {
		    $billingAddress->default = 1;
		    $billingAddress->save();
	    }
	    if(!$user->default_shipping_address)
	    {
		    $shippingAddress->default = 1;
		    $shippingAddress->save();
	    }


	    //$user->save();

        //clear cart
        $cart->is_active = 0;
        $cart->save();

        \Cookie::queue(\Cookie::forget('cart_token'));

        return $order;
    }
}