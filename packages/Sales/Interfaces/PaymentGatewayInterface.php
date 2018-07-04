<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 25/06/18
 * Time: 5:52 PM
 */
namespace Czone\Sales\Interfaces;

interface PaymentGatewayInterface{

	public function processPayment(\Czone\Sales\Models\Transaction $transaction, $returnUrl);

    public function receiveResponse():array ;

    public function getTransactionStatus($transactionId);

    public function getSettingsForm();

	public static function getSettingsUrl(): string ;

	public static function getMatchUrl(): string ;

}