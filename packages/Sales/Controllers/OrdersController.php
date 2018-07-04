<?php
/**
 * Created by PhpStorm.
 * User: admin1
 * Date: 11/12/17
 * Time: 4:59 PM
 */

namespace Czone\Sales\Controllers;


use App\Http\Controllers\Controller;
use Czone\Core\Api\Classes\Constants;
use Czone\Core\Api\Classes\PDFHelper;
use Czone\Core\Api\CrudControllerTrait;
use Czone\Core\Countries\Models\Country;
use Czone\Core\Registrations\Models\Registration;
use Czone\ECommerce\Catalog\Models\Product;
use Czone\ECommerce\Customers\Models\Customer;
use Czone\Core\Users\Models\User;
use Czone\ECommerce\Catalog\Models\ProductVariant;
use Czone\Sales\Events\OrderCanceled;
use Czone\Sales\Events\OrderRefunded;
use Czone\Sales\Events\OrderShipped;
use Czone\Sales\Models\Invoice;
use Czone\Sales\Models\Order;
use Czone\Sales\Models\OrderAddress;
use Czone\Sales\Models\PaymentMethod;
use Czone\Shipments\Models\Shipment;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrdersController extends Controller
{
    use CrudControllerTrait;

    public static $_modelClass = Order::class;


	private function getModel($model)
	{
		if(!$model instanceof \Eloquent){
			$modelClass = self::getModelClass();
			$model = $modelClass::findOrFail($model);
		}

		return $model;
	}

	protected function updateOrderStatus(Request $request, $model)
	{
		$model  =   $this->getModel($model);
		$status = $request->input('status');
		if($status && array_key_exists($status, Order::getStatusOptions()))
		{
			if($status  ==  Order::STATUS_CANCELED)
			{
				if($model->status == Order::STATUS_PAID || $model->status == Order::STATUS_PLACED)
				{
					$model->status  =   $status;
					$model->save();

					\Event::fire(new OrderCanceled($model));
				}

			}else{
				$model->status  =   $status;
				$model->save();
			}
		}

		if(\Request::ajax() || \Request::wantsJson()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Updated');
		}
	}

	protected function viewFulfillment($model)
	{
		$model = Order::findOrFail($model);
		$model->load(['items.orderable', 'shipments.shipmentItems', 'billingAddress', 'shippingAddress']);
		return view($this->getViewNamespace().'.order_fulfillment', compact('model'));
	}

	protected function updateFulfillment($order)
	{
		$order = Order::findOrFail($order);

		$data = \Request::input('shipments');

		$data['order_id']   =   $order->id;

		$model = app(Shipment::class)->saveRelated($data, ['shipmentItems']);

		// remove this line if we allow user to partially fulfill shipment and manage status accordingly
		$order->fulfillment_status = Order::STATUS_FULFILLMENT_FULFILLED;
		$order->save();


		\Event::fire(new OrderShipped($model->load('shipmentItems.item')));

		if(\Request::ajax() || \Request::wantsJson()){
			return $order;
		}else{
			return redirect('/admin/sales/orders/view/'.$order->id)->with('success', 'Updated');
		}
	}

	protected function updatePaymentStatus($model)
	{
		$status = \Request::input('payment_status');


		if($status && array_key_exists($status, Order::getPaymentStatusOptions()))
		{
			$model = $this->getModel($model);
			$model->payment_status = $status;
			$model->save();

			if($status  ==  Order::STATUS_PAYMENT_REFUNDED)
			{
				\Event::fire(new OrderRefunded($model));
			}
		}

		if(\Request::ajax() || \Request::wantsJson()){
			return $model;
		}else{
			return redirect()->back()->with('success', 'Updated');
		}
	}

	public function userIndex()
	{
		$orders =  Order::applyFilters(\Request::input('filters', []))
						->where('customer_id', \Auth::id())
						->orderBy('created_at', 'desc')
						->paginate()
					;

		if(\Request::ajax() || \Request::wantsJson()){
			return $orders;
		}else {
			return view('sales::orders.user_orders', compact('orders'));
		}
	}


    public function index(){
        $query =  Order::applyFilters(\Request::input('filters', []))
            ->select('orders.*', 'customers.name as customer')
            ->leftJoin('customers', 'customers.id', '=', 'orders.customer_id')
        ;
        if(\Request::input('user_id')){
            $query->where('customer_id', \Request::input('user_id'));
        }
        if(\Request::input('keyword')){
            $query->whereMatch(
                Order::$fulltextColumns,
                \Request::input('keyword'),
                'ALL_WORDS'
            );
        }
        $results = $query
            ->orderBy(\Request::input('sortBy', 'id'), \Request::input('sortDir', 'DESC'))
            ->paginate();
        if(\Request::ajax() || \Request::wantsJson()){
            return $results;
        }else{
            return response()->view($this->getViewNamespace().'.table', [
                'schema' => [
                    'user.name' => [
                        'ui:widget' => 'text',
                        'label' => 'User name'
                    ],
                    'id' => [
                        'ui:widget' => 'range'
                    ],
                    'status' => [
                        'ui:widget' => 'select',
                        'list' => app(Order::class)->getStatusOptions()
                    ]
                ],
                'data' => $results
            ]);
        }
    }

    protected function add(){
        $modelClass = self::getModelClass();
        $model =  app($modelClass);
        $countries = Country::pluck('title', 'country_code');
        $paymentMethods = PaymentMethod::pluck('title', 'id');
        return response()->view($this->getViewNamespace().'.form', compact('countries', 'paymentMethods'));
    }

    protected function duplicate($modelId)
    {
        $model = $this->_getOrderData($modelId);
        $countries = Country::pluck('title', 'country_code');
        $paymentMethods = PaymentMethod::pluck('title', 'id');
        return response()->view($this->getViewNamespace().'.form', compact('countries', 'paymentMethods', 'model'));
    }

    protected function view($modelId)
    {
        $model = $this->_getOrderData($modelId);
        $countries = Country::pluck('title', 'country_code');
        $paymentMethods = PaymentMethod::pluck('title', 'id');
	    $paymentStatus = Order::getPaymentStatusOptions();
	    $fulfillmentStatus = Order::getFulfillmentStatusOptions();
        $action = 'view';
        return response()->view('sales::orders.view', compact('countries', 'paymentMethods', 'model', 'action', 'paymentStatus', 'fulfillmentStatus'));
    }

    protected function _getOrderData($modelId){
        $model = Order::with(['paymentMethod', 'customer' => function($query){
				            $query->withCount('orders');
				        },
				        'items.orderable',
				        'shippingAddress',
				        'billingAddress',
                        'shipments.shipmentItems.item'
                    ])
                      ->findOrFail($modelId);
        $model->customer_email = $model->customer->email;
        $model->address_billing = (int)(array_except($model->shippingAddress->toArray(), ['id', 'address_type']) == array_except($model->billingAddress->toArray(), ['id', 'address_type']));
        return $model;
    }

    //Create new order from admin section
    public function save(Request $request){
        // validation
        $rules = [
            'customer_email' => 'required',
            'payment_method_id' => 'required',
            'items' => 'required|array|min:1',
            'shippingAddress.address1'      =>  'required',
            'shippingAddress.city'          =>  'required',
            'shippingAddress.state'         =>  'required',
            'shippingAddress.country_code'  =>  'required',
            'shippingAddress.zip'           =>  'required'
        ];
        if($request->input('billing_address') != 1)
        {
            $rules = array_merge($rules, [
                'billingAddress.address1'      =>  'required',
                'billingAddress.city'          =>  'required',
                'billingAddress.state'         =>  'required',
                'billingAddress.country_code'  =>  'required',
                'billingAddress.zip'           =>  'required'
            ]);
        }

        $this->validate($request, $rules);

        $request = \Request::except(['customer_email', 'billing_address']);
        $user = Registration::where('email', \Request::input('customer_email'))
	            ->where('userable_type', app(Customer::class)->getTable())
	            ->first();

        if(!$user){
            throw ValidationException::withMessages(['customer_email' => 'This customer does not exist']);
        }
        $order = app(Order::class);
        $order->customer_id= $user->userable->id;
        $order->status = Order::STATUS_PLACED;

        foreach ($request['items'] as $idx => $item){
            $request['items'][$idx] = array_only($item, ['orderable_id', 'orderable_type', 'quantity']);
            if($item['orderable_type'] == 'products'){
                $orderable = Product::findOrFail($item['orderable_id']);
            }else if($item['orderable_type'] == 'product_variants'){
                $orderable = ProductVariant::findOrFail($item['orderable_id']);
            }else{
                throw ValidationException::withMessages(['product' => 'This product does not exist']);

            }
            $request['items'][$idx]['price'] = $orderable->price;
        }
        $request['shippingAddress']['address_type'] = OrderAddress::ADDRESS_TYPE_SHIPPING;
        if(\Request::input('billing_address') == 1){
            $request['billingAddress'] = $request['shippingAddress'];
        }
        $request['billingAddress']['address_type'] = OrderAddress::ADDRESS_TYPE_BILLING;

        $order->saveRelated($request, ['items', 'shippingAddress', 'billingAddress']);


        $invoice = app(Invoice::class);
        $invoice->order_id = $order->id;
        $invoice->save();

        if(\Request::ajax() || \Request::wantsJson()){
            return $order;
        }else{
            return redirect()->back()->with('success', 'Order has been created');
        }
    }

    protected function userView(\Eloquent $model)
    {
        if($model->customer_id != \Auth::id()){
            throw new AuthorizationException('Your are not authorized to view data');
        }

        $model->load('items.orderable');
	    $model->load(['customer', 'shippingAddress', 'billingAddress']);

	    if(\Request::ajax() || \Request::wantsJson()){
		    return response()->json($model);
	    }else{
	    	return view('sales::orders.order_view', compact('model'));
	    }

    }

    protected function downloadInvoice(Order $order){
        if($order->customer_id!= \Auth::id()){
            throw new AuthorizationException('Your are not authorized to view data');
        }
        /*echo '<pre>';
        print_r($order->invoice->order->items);

	    exit;*/

        $pdf = PDFHelper::fromViewToPDF('sales::invoice', ['invoice' => $order->invoice], 'Invoice', 'S');

        return response()->attachment($pdf, Constants::MIME_TYPE_PDF, 'invoice'.$order->invoice->id.'.pdf');
    }

}