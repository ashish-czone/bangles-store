<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 02/02/18
 * Time: 3:46 PM
 */

namespace Czone\Sales\Models;


use Czone\Core\Media\Traits\HasMedia;

class PaymentMethod extends \Eloquent
{

	use HasMedia;

	protected $fillable = ['title', 'status', 'process_payment'];

	protected $attributes   =   [
		'status'   =>  self::STATUS_PUBLISHED,

	];

	protected $rules    =   [
								'title' =>  'required|max:255',
								'status'   =>  'required|max:255'
							];

	public static function getStatusOptions()
	{
		return [
			self::STATUS_PUBLISHED    =>  'Published',
			self::STATUS_DRAFT   =>  'Draft'
		];
	}

	public function paymentMethodProcessors()
	{
		return $this->hasMany(PaymentMethodProcessor::class);
	}

}