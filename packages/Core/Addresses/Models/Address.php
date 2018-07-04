<?php

namespace Czone\Core\Addresses\Models;

use Czone\Core\Countries\Models\Country;

class Address extends \Eloquent
{
	public $timestamps      =   false;

	protected $fillable = ['phone', 'address1', 'address2', 'city', 'state', 'zip', 'country_code', 'userable_id', 'userable_type', 'address_type', 'default'];

	protected $appends = ['formatted_address'];

	protected     $adminFillable = ['phone', "latitude","longitude","address1","address2","city","state","zip","country", 'userable_id', 'userable_type', 'address_type', 'default'];

	protected $rules = [

		'phone'         =>  'required|max:25',
		'address1'      =>  'required|max:1000',
		'address2'      =>  'max:1000',
		'city'          =>  'required|max:1000',
		'state'         =>  'required|max:1000',
		'country_code'  =>  'required|max:3',
		'zip'           =>  'required|max:255'
	];


	public function country()
	{
		return $this->hasOne(Country::class, 'country_code', 'country_code');
	}

	public function getFormattedAddressAttribute()
	{
		return 'Phone '.$this->phone.', '.$this->address1.', '.$this->address2.', '.$this->zip.', '.$this->city.', '.$this->state.', '.$this->country->title;
	}

}