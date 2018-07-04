<?php

namespace Czone\Tax\Models;

class TaxRule extends \Eloquent
{
	protected $rules = [
		'title'         =>  'required|max:255',
		'rate'          =>  'required|numeric',
		'tax_class_id'  =>  'required'
	];

	protected $fillable = ['title', 'rate', 'tax_class_id'];

	public function taxClass()
	{
		$this->belongsToMany(TaxClass::class);
	}
}