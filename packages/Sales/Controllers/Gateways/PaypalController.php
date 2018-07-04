<?php
namespace Czone\Sales\Controllers\Gateways;

use Anouar\Paypalpayment\PaypalPayment;
use App\Http\Controllers\Controller;
use Czone\Sales\Events\PaymentSuccess;
use Czone\Sales\Models\Order;


use Illuminate\Http\Request;
use PayPal\Api\Amount;
use PayPal\Api\Item;
use PayPal\Api\ItemList;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Exception\PayPalConnectionException;
use PayPal\Rest\ApiContext;

class PaypalController extends Controller {

    protected $paypalPayment;

    private $_api_context;

    public function __construct()
    {
        $this->paypalPayment = new PaypalPayment(config('paypal_payment'));
        /** setup PayPal api context **/
        $paypal_conf = config('paypal_payment');
        $this->_api_context = new ApiContext(new OAuthTokenCredential($paypal_conf['account']['client_id'], $paypal_conf['account']['client_secret']));
        $this->_api_context->setConfig($paypal_conf['settings']);
    }

    /*
    * Process payment using credit card
    */
    public function paywithCreditCard(Order $order)
    {
        // ### Address
        // Base Address object used as shipping or billing
        // address in a payment. [Optional]
        $shippingAddress = $this->paypalPayment->shippingAddress();
        $shippingAddress->setLine1("3909 Witmer Road")
            ->setLine2("Niagara Falls")
            ->setCity("Niagara Falls")
            ->setState("NY")
            ->setPostalCode("14305")
            ->setCountryCode("US")
            ->setPhone("716-298-1822")
            ->setRecipientName("Jhone");

        // ### CreditCard
        $card = $this->paypalPayment->creditCard();
        $card->setType("visa")
            ->setNumber("4032036942198688")
            ->setExpireMonth("12")
            ->setExpireYear("2022")
            ->setCvv2("456")
            ->setFirstName("Joe")
            ->setLastName("Shopper");

        // ### FundingInstrument
        // A resource representing a Payer's funding instrument.
        // Use a Payer ID (A unique identifier of the payer generated
        // and provided by the facilitator. This is required when
        // creating or using a tokenized funding instrument)
        // and the `CreditCardDetails`
        $fi = $this->paypalPayment->fundingInstrument();
        $fi->setCreditCard($card);

        // ### Payer
        // A resource representing a Payer that funds a payment
        // Use the List of `FundingInstrument` and the Payment Method
        // as 'credit_card'
        $payer = $this->paypalPayment->payer();
        $payer->setPaymentMethod("credit_card")
            ->setFundingInstruments([$fi]);

        $item1 = $this->paypalPayment->item();
        $item1->setName('Ground Coffee 40 oz')
            ->setDescription('Ground Coffee 40 oz')
            ->setCurrency('GBP')
            ->setQuantity(1)
            ->setTax(0.3)
            ->setPrice(7.50);

        $item2 = $this->paypalPayment->item();
        $item2->setName('Granola bars')
            ->setDescription('Granola Bars with Peanuts')
            ->setCurrency('GBP')
            ->setQuantity(5)
            ->setTax(0.2)
            ->setPrice(2);


        $itemList = $this->paypalPayment->itemList();
        $itemList->setItems([$item1,$item2])
            ->setShippingAddress($shippingAddress);


        $details = $this->paypalPayment->details();
        $details->setShipping("1.2")
            ->setTax("1.3")
            //total of items prices
            ->setSubtotal("17.5");

        //Payment Amount
        $amount = $this->paypalPayment->amount();
        $amount->setCurrency("GBP")
            // the total is $17.8 = (16 + 0.6) * 1 ( of quantity) + 1.2 ( of Shipping).
            ->setTotal("20")
            ->setDetails($details);

        // ### Transaction
        // A transaction defines the contract of a
        // payment - what is the payment for and who
        // is fulfilling it. Transaction is created with
        // a `Payee` and `Amount` types

        $transaction = $this->paypalPayment->transaction();
        $transaction->setAmount($amount)
            //->setItemList($itemList)
            ->setDescription("Payment description")
            //->setInvoiceNumber(uniqid())
        ;

        // ### Payment
        // A Payment Resource; create one using
        // the above types and intent as 'sale'

        $payment = $this->paypalPayment->payment();

        $payment->setIntent("sale")
            ->setPayer($payer)
            ->setTransactions([$transaction]);

        try {
            // ### Create Payment
            // Create a payment by posting to the APIService
            // using a valid ApiContext
            // The return object contains the status;
            $payment->create($this->paypalPayment->apiContext());
        } catch (PayPalConnectionException $ex) {
            return response()->json(["error" => $ex->getMessage()], 400);
        }

        $response = $payment->toArray();
        if($response['state'] === 'created'){
            \Event::fire(new PaymentSuccess($order, $response));
        }
        return response()->json([$payment->toArray()], 200);
    }

    /*
    * Process payment with express checkout
    */
    public function paywithPaypal()
    {
        // ### Address
        // Base Address object used as shipping or billing
        // address in a payment. [Optional]
        /*$shippingAddress= $this->paypalPayment->shippingAddress();
        $shippingAddress->setLine1("3909 Witmer Road")
            ->setLine2("Niagara Falls")
            ->setCity("Niagara Falls")
            ->setState("NY")
            ->setPostalCode("14305")
            ->setCountryCode("US")
            ->setPhone("716-298-1822")
            ->setRecipientName("Jhone");*/

        // ### Payer
        // A resource representing a Payer that funds a payment
        // Use the List of `FundingInstrument` and the Payment Method
        // as 'credit_card'
        $payer = $this->paypalPayment->payer();
        $payer->setPaymentMethod("paypal");

        $item1 = $this->paypalPayment->item();
        $item1->setName('Ground Coffee 40 oz')
            ->setDescription('Ground Coffee 40 oz')
            ->setCurrency('GBP')
            ->setQuantity(1)
            ->setTax(0.3)
            ->setPrice(7.50);

        /*$item2 = $this->paypalPayment->item();
        $item2->setName('Granola bars')
            ->setDescription('Granola Bars with Peanuts')
            ->setCurrency('GBP')
            ->setQuantity(5)
            ->setTax(0.2)
            ->setPrice(2);*/


        $itemList = $this->paypalPayment->itemList();
        $itemList->setItems([$item1]);


        $details = $this->paypalPayment->details();
        $details->setShipping("1.2")
            ->setTax("1.3")
            //total of items prices
            ->setSubtotal("17.5");

        //Payment Amount
        $amount = $this->paypalPayment->amount();
        $amount->setCurrency("GBP")
            // the total is $17.8 = (16 + 0.6) * 1 ( of quantity) + 1.2 ( of Shipping).
            ->setTotal("20")
            ->setDetails($details);

        // ### Transaction
        // A transaction defines the contract of a
        // payment - what is the payment for and who
        // is fulfilling it. Transaction is created with
        // a `Payee` and `Amount` types

        $transaction = $this->paypalPayment->transaction();
        $transaction->setAmount($amount)

            ->setDescription("Payment description")
            ;

        // ### Payment
        // A Payment Resource; create one using
        // the above types and intent as 'sale'

        $redirectUrls = $this->paypalPayment->redirectUrls();
        $redirectUrls->setReturnUrl(\Request::input('returnUrl'))
            ->setCancelUrl(\Request::input('failureUrl'));

        $payment = $this->paypalPayment->payment();

        $payment->setIntent("sale")
            ->setPayer($payer)
            ->setRedirectUrls($redirectUrls)
            ->setTransactions([$transaction]);

        try {
            // ### Create Payment
            // Create a payment by posting to the APIService
            // using a valid ApiContext
            // The return object contains the status;
            $payment->create($this->paypalPayment->apiContext());

        } catch (PayPalConnectionException $ex) {
            return response()->json(["error" => $ex->getMessage()], 400);
        }

        return response()->json([$payment->toArray(), 'approval_url' => $payment->getApprovalLink()], 200);
    }

    public function success(Request $request)
    {
        $id = $request->input('paymentId');
        $token = $request->input('paypal_token');
        $payer_id = $request->input('PayerID');

        $payment = $this->paypalPayment->getById($id, $this->_api_context);

        $paymentExecution = $this->paypalPayment->PaymentExecution();

        $paymentExecution->setPayerId($payer_id);
        $executePayment = $payment->execute($paymentExecution, $this->_api_context);

        \Log::info('Line '.__LINE__);
        // Clear the shopping cart, write to database, send notifications, etc.
        $transactions = $payment->getTransactions();
        //$orderId = \Session::get('paypal_payment_id.'. $payment->getId());
        \Log::info('Line '.__LINE__);
        $orderId = $transactions[0]->getCustom();
        $order = Order::findOrFail($orderId);
        \Log::info('Line '.__LINE__);
        \Event::fire(new PaymentSuccess($order, [
            'payment_method' => 'paypal',
            'user_id' => \Auth::id()
        ]));
        \Log::info('Line '.__LINE__);
        // Thank the user for the purchase
        return ['message' => 'Payment was successful', 'order' => $order];
    }

    public function failure()
    {
        // Curse and humiliate the user for cancelling this most sacred payment (yours)
        return response()->json(['message' => 'Payment failed.']);
    }

    /**
     * Store a details of payment with paypal.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function postPaymentWithpaypal(Order $order, Request $request)
    {
        $payer = new Payer();
        $payer->setPaymentMethod('paypal');

        $items = [];
        foreach ($order->items as $orderItem) {
            $item = new Item();

            $item->setName($orderItem->title) /** item name **/
                ->setCurrency('GBP')
                ->setQuantity($orderItem->quantity)
                ->setPrice($orderItem->price); /** unit price **/

            $items[] = $item;
        }


        $item_list = new ItemList();
        $item_list->setItems($items);

        $amount = new Amount();
        $amount->setCurrency('GBP')
            ->setTotal($order->total);

        $transaction = new Transaction();
        $transaction->setAmount($amount)
            ->setItemList($item_list)
            ->setDescription('Payment for order#'.$order->getKey())
            ->setCustom($order->getKey())
        ;


        $redirect_urls = new RedirectUrls();

        $redirect_urls->setReturnUrl(\Request::input('returnUrl'))
            ->setCancelUrl(\Request::input('failureUrl'));

        $payment = new Payment();
        $payment->setIntent('Sale')
            ->setPayer($payer)
            ->setRedirectUrls($redirect_urls)
            ->setTransactions(array($transaction));
        /** dd($payment->create($this->_api_context));exit; **/
        try {
            $payment->create($this->_api_context);
        } catch (PayPalConnectionException $ex) {
            return response()->json(["error" => $ex->getMessage()], 400);
        }

        foreach($payment->getLinks() as $link) {
            if($link->getRel() == 'approval_url') {
                $redirect_url = $link->getHref();
                break;
            }
        }

        /** add payment ID to session **/
        \Session::put('paypal_payment_id.'. $payment->getId(), $order->getKey());

        /** redirect to paypal **/
        return ['approval_url' => $redirect_url, 'paypal_payment_id' => $payment->getId()];

    }

}