<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 02/02/18
 * Time: 1:10 PM
 */

namespace Czone\Sales\Models;


use Czone\Core\Countries\Models\Country;

class OrderAddress extends \Eloquent
{

    const ADDRESS_TYPE_SHIPPING = 'shipping';
    const ADDRESS_TYPE_BILLING = 'billing';

	protected $appends = ['formatted_address'];

    protected $fillable = ['address1', 'address2', 'city', 'state', 'zip', 'country_code', 'order_id', 'address_type', 'phone'];

	protected $rules = [
				'phone'   =>  'required|max:25',
				'address1'  =>  'required|max:1000',
				'address2'  =>  'max:1000',
				'city'      =>  'required|max:1000',
				'state'     =>  'required|max:1000',
				'country_code'=>'required|max:3',
				'zip'       =>  'required|max:255',
				'order_id'  =>  'numeric',
				'address_type'=> 'max:255'
	];

    public function order(){
        return $this->belongsTo(Order::class);
    }

    public static function getAddressTypeOptions(){
        return [
            self::ADDRESS_TYPE_BILLING => 'Billing',
            self::ADDRESS_TYPE_SHIPPING => 'Shipping'
        ];
    }

	public function country()
	{
		return $this->hasOne(Country::class, 'country_code', 'country_code');
	}

	public function getFormattedAddressAttribute()
	{
		return 'Phone No. '.$this->contact.'<br/>'.$this->address1.'<br/>'.$this->address2.'<br/>'.$this->zip.'<br/>'.$this->city.'<br/>'.$this->state.'<br/>'.$this->country->title;
	}
}