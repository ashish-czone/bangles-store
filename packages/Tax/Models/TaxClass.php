<?php

namespace Czone\Tax\Models;

class TaxClass extends \Eloquent
{

	protected $rules = [
		'title' =>  'required|max:255',
		'hsn_code'  =>  'max:255'
	];

	protected $fillable = ['title', 'hsn_code'];

	public function taxRules()
	{
		return $this->hasMany(TaxRule::class);
	}

}