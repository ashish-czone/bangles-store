<?php

namespace Czone\Sales\Events;

use Czone\Sales\Models\Order;
use Czone\Sales\Models\Transaction;
use Illuminate\Queue\SerializesModels;

class PaymentSuccess
{
    use SerializesModels;

    /**
     *
     * @var Transaction
     */
    public $transaction;

    public $data;

    public function __construct($transaction, array $data)
    {
        $this->transaction = $transaction;
        $this->data = $data;
    }

}