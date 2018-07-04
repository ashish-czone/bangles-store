<?php

namespace Czone\Core\Currencies\Models;

class Currency extends \Eloquent
{
    public $table = 'currencies';
    protected $primaryKey = 'currency_id';
    public $incrementing = false;
	public $timestamps = false;

	public $rules = [
		"currency_code" =>  'required|max:3|unique:currencies,currency_code',
		"symbol"    =>  'required|unique:currencies,symbol',
		"title"     =>  'required|unique:currencies,title'
	];
    //Fields- currency_id(Primary), currency_code, symbol, title
}