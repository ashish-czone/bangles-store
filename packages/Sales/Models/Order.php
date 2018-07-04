<?php

namespace Czone\Sales\Models;

use Czone\ECommerce\Customers\Models\Customer;
use Czone\Core\Loggable\Traits\Loggable;
use Czone\Core\Users\Models\User;
use Czone\Shipments\Models\Shipment;

class Order extends \Eloquent
{

    use Loggable;

    public $timestamps = true;

	protected $primaryKey = 'id';

    protected $rules = [
        'customer_id' => 'required|numeric',
        'status'    =>  'required|max:255',
	    'notes'     =>  'max:1000',
	    'payment_method_id' =>  'numeric',
	    'payment_status'    =>  'max:255',
	    'fulfillment_status'=>  'max:255'

    ];


	protected $attributes = [
		'payment_status'    =>  self::STATUS_PAYMENT_PENDING,
		'fulfillment_status'=>  self::STATUS_FULFILLMENT_UNFULFILLED
	];

	protected $fillable =   ["notes", "payment_method_id"];

	//---------- ORDER STATUS

    const STATUS_PLACED                             = 'placed';
    const STATUS_PAID                               = 'paid';
	const STATUS_CHECKOUT_INIT                      = 'checkout_init';
	const STATUS_CHECKOUT_CUSTOMER_IDENTIFIED       = 'checkout_customer_identified';
	const STATUS_CHECKOUT_PAYMENT_METHOD_SELECTED   = 'checkout_payment_method_selected';
	const STATUS_CANCELED                           = 'canceled';
	const STATUS_REFUNDED                           = 'refunded';

	//---------- PAYMENT STATUS

	const STATUS_PAYMENT_AUTHORIZED         =   'authorized';
	const STATUS_PAYMENT_PAID               =   'paid';
	const STATUS_PAYMENT_PARTIALLY_REFUNDED =   'partially_refunded';
	const STATUS_PAYMENT_PARTIALLY_PAID     =   'partially_paid';
	const STATUS_PAYMENT_PENDING            =   'pending';
	const STATUS_PAYMENT_REFUNDED           =   'refunded';
	const STATUS_PAYMENT_UNPAID             =   'unpaid';
	const STATUS_PAYMENT_VOIDED             =   'voided';
	const STATUS_PAYMENT_ANY                =   'any';

	//---------- FULFILLMENT STATUS

	const STATUS_FULFILLMENT_FULFILLED              =   'fulfilled';
	const STATUS_FULFILLMENT_NOT_FULFILLED          =   'not_fulfilled';
	const STATUS_FULFILLMENT_PARTIALLY_FULFILLED    = 'partially_fulfilled';
	const STATUS_FULFILLMENT_UNFULFILLED            =   'unfulfilled';


    public static $fulltextColumns = ['notes', 'orders.status'];

	public static function getFulfillmentStatusOptions()
	{
		return [
			self::STATUS_FULFILLMENT_FULFILLED      =>  'Fulfilled',
			self::STATUS_FULFILLMENT_UNFULFILLED    =>  'Unfulfilled',

			/*self::STATUS_FULFILLMENT_NOT_FULFILLED  =>  'Not Fulfilled',
			self::STATUS_FULFILLMENT_PARTIALLY_FULFILLED=> 'Partially Fulfilled',*/
		];
	}

	public static function getPaymentStatusOptions()
	{
		return [
			self::STATUS_PAYMENT_AUTHORIZED     =>  'Authorized',
			self::STATUS_PAYMENT_PAID           =>  'Paid',
			self::STATUS_PAYMENT_PARTIALLY_REFUNDED => 'Partially Refunded',
			self::STATUS_PAYMENT_PARTIALLY_PAID =>  'Partially Paid',
			self::STATUS_PAYMENT_PENDING        =>  'Pending',
			self::STATUS_PAYMENT_REFUNDED       =>  'Refunded',
			self::STATUS_PAYMENT_UNPAID         =>  'Unpaid',
			self::STATUS_PAYMENT_VOIDED         =>  'Voided',
			self::STATUS_PAYMENT_ANY            =>  'Any'
		];
	}

    public function getLoggableAttributes(): array
    {
        return ['status'];
    }

    public static function getStatusOptions()
    {
        return [
            self::STATUS_PLACED                             => 'Placed',
	        self::STATUS_CHECKOUT_INIT                      => 'Checkout',
	        self::STATUS_CHECKOUT_CUSTOMER_IDENTIFIED       => 'Customer Info',
	        self::STATUS_CHECKOUT_PAYMENT_METHOD_SELECTED   => 'Checkout_Payment_method_selected',
	        self::STATUS_CANCELED                           => 'Canceled',
        ];
    }

    public function shipments()
    {
    	return $this->hasMany(Shipment::class)->orderBy('created_at', 'desc');
    }

    public function paymentMethod()
    {
    	return $this->belongsTo(PaymentMethod::class);
    }

    public function customer(){
        return $this->belongsTo(Customer::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function items(){
        return $this->hasMany(OrderItem::class);
    }

    public function onPaymentReceived(array $data){
	    foreach ($this->items as $item){
            $item->orderable->onPaymentReceived($this);
        }
        //Insert into payments table, and
    }

    public function shippingAddress(){
        return $this->hasOne(OrderAddress::class)->where('address_type', OrderAddress::ADDRESS_TYPE_SHIPPING);
    }

    public function billingAddress(){
        return $this->hasOne(OrderAddress::class)->where('address_type', OrderAddress::ADDRESS_TYPE_BILLING);
    }

    public function updateTotalAmount(){
        $amount = $this->items()->selectRaw('SUM(price*quantity) as total, SUM(tax_amount) as total_tax_amount')->first();
        $this->total_amount = $amount->total;
	    $this->total_tax_amount = $amount->total_tax_amount;
        $this->save();
    }
}