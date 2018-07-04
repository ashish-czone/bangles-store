<?php

namespace Czone\Credits\Models;

use Czone\Sales\Models\Order;
use Czone\Sales\Traits\Orderable;

class CreditPlan extends \Czone\Credits\Models\Generated\CreditPlan
{
    use Orderable;
    //title, credits, amount

    protected $casts = [
        'credits' => 'float',
        'amount' => 'float'
    ];

    protected $rules = [
        'title' => 'required',
        'credits'    =>  'required',
        'amount'    =>  'required'
    ];


    public function onPaymentReceived(Order $order)
    {
        $creditLog = app(CreditLog::class);
        $creditLog->user_id = $order->user_id;
        $creditLog->credits = $this->credits;
        $creditLog->save();
    }
}