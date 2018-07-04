<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 11/06/18
 * Time: 2:40 PM
 */
namespace Czone\PaytmGateway;

use Czone\Core\Api\Utils;
use Czone\Sales\Interfaces\PaymentGatewayInterface;
use Czone\Sales\Models\Transaction;

class PaytmGatewayHelper implements PaymentGatewayInterface
{
    public function processPayment(Transaction $transaction, $returnUrl){
        //Add additional data to post
        $_POST = [
            "ORDER_ID" => $transaction->id,
            "CUST_ID" => \Auth::id(),
            "INDUSTRY_TYPE_ID" => "Retail",
            "CHANNEL_ID" => "WEB",
            "TXN_AMOUNT" => $transaction->amount,
            "CALLBACK_URL" => $returnUrl
        ];
        include('code/pgRedirect.php');
        //Since the page above issues a location header, we should exit immediately to let it be processed
        exit();
    }

    public function receiveResponse():array {
        header("Pragma: no-cache");
        header("Cache-Control: no-cache");
        header("Expires: 0");

// following files need to be included
        require_once("code/lib/config_paytm.php");
        require_once("code/lib/encdec_paytm.php");

        $paytmChecksum = "";
        $paramList = array();
        $isValidChecksum = "FALSE";

        $paramList = $_POST;
        $paytmChecksum = isset($_POST["CHECKSUMHASH"]) ? $_POST["CHECKSUMHASH"] : ""; //Sent by Paytm pg

//Verify all parameters received from Paytm pg to your application. Like MID received from paytm pg is same as your application�s MID, TXN_AMOUNT and ORDER_ID are same as what was sent by you to Paytm PG for initiating transaction etc.
        $isValidChecksum = verifychecksum_e($paramList, PAYTM_MERCHANT_KEY, $paytmChecksum); //will return TRUE or FALSE string.


        if($isValidChecksum == "TRUE") {
            //echo "<b>Checksum matched and following are the transaction details:</b>" . "<br/>";
            if ($_POST["STATUS"] == "TXN_SUCCESS") {
                $error = false;
                //Process your transaction here as success transaction.
                //Verify amount & order id received from Payment gateway with your application's order id and amount.
            }
            else {
                $error = "Transaction status is failure";
            }

            if (isset($_POST) && count($_POST)>0 )
            {
                foreach($_POST as $paramName => $paramValue) {
                    echo "<br/>" . $paramName . " = " . $paramValue;
                }
            }


        }
        else {
            $error = "Checksum mismatched.";
            //Process transaction as suspicious.
        }

        // FINISH TRANSACTION - Process the VPC Response Data
        if($error){
            return ['error' => $error, 'transaction_id' => $_POST['ORDERID'], 'data' => $_POST];
        }else{
            return ['transaction_id' => $_POST['ORDERID'], 'data' => $_POST];
        }
    }

    public function getTransactionStatus($transactionId)
    {
        return Utils::getResponseFromUrl('');
    }

    public function getSettingsForm()
    {
        return view('paytm::form');
    }

	public static function getMatchUrl(): string {
		return 'admin/paytm_gateway/paytm_gateway/*';
	}

	public static function getSettingsUrl(): string {
		return url('/admin/paytm_gateway/paytm_gateway/config');
	}
}