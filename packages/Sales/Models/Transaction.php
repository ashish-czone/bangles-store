<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 29/09/17
 * Time: 2:19 PM
 */

namespace Czone\Sales\Models;


use Czone\Core\Users\Models\User;

class Transaction extends \Eloquent
{
    //order_id, user_id, created_at, payment_method, raw_data, txn_type (payment || refund || advance)

    public $timestamps = true;

    protected     $fillable =   ["order_id", "payment_gateway","raw_data", "payment_method_id"];

    const TXNTYPE_PAYMENT = 'payment';
    const TXNTYPE_REFUND = 'refund';
    const TXNTYPE_ADVANCE = 'advance';

    const STATUS_PENDING = 'pending';
    const STATUS_COMPLETED = 'completed';

    public $casts = [
        'raw_data' => 'array',
        'order_id' => 'number',
    ];

    public $attributes = [
        'status' => self::STATUS_PENDING,
        'txn_type' => self::TXNTYPE_PAYMENT
    ];

    public function order(){
        return $this->belongsTo(Order::class);
    }

    public function invoice(){
        return $this->hasOne(Invoice::class);
    }

    public function userable()
    {
        return $this->morphTo();
    }

    public function paymentMethod(){
        return $this->belongsTo(PaymentMethod::class);
    }
}