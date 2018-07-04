<?php
namespace Czone\Subscriptions\Services;

use Czone\Core\Users\Models\User;
use Czone\Sales\Orders\Models\Order;
use Czone\Subscriptions\Console\Commands\SubscriptionExpired;
use Czone\Subscriptions\Events\SubscriptionActivatedEvent;
use Czone\Subscriptions\Models\Subscription;
use Czone\Subscriptions\Models\SubscriptionPlan;
use Illuminate\Support\Facades\App;
use Czone\Core\Authorization\Models\UserRole;
use Czone\Core\Authorization\Services\AuthorizationService;
use DB;
use Illuminate\Support\Facades\Mail;

class SubscriptionService{

    protected $_authorizationService;
    protected $_subscriptionTypeService;

    public function __construct(AuthorizationService $authorizationService, SubscriptionTypeService $subscriptionTypeService)
    {
        $this->_authorizationService    =   $authorizationService;
        $this->_subscriptionTypeService =   $subscriptionTypeService;
    }

    public function isActiveSubscriber(int $user_id)
    {
        $result =   $this->getBaseQuery()
                    ->where('subscriptions.user_id', $user_id)
                    ->whereRaw('subscriptions.expiring_at >= now()' )
                    ->orderBy('subscriptions.expiring_at', 'desc')
                    ->first();

        return $result;
    }



    public function getSubscriptions(array $criteria = []){

        $query = $this->getBaseQuery();

        if(isset($criteria['email'])){
            $query->where('users.email', 'like', '%'.$criteria['email'].'%');
        }

        if(isset($criteria['subscription_type'])){
            $query->where('subscription_types.title', 'like', '%'.$criteria['subscription_type'].'%');
        }


        $result = $query->get();

        return $result;
    }

    public function getSubscriptionById(int $subscriptionId){

        $query = $this->getBaseQuery();

        return $query::where('subscriptions.subscription_id', $subscriptionId)
            ->first()
        ;

    }

    protected function getBaseQuery(){

        return Subscription::select(['subscriptions.subscription_id', 'subscriptions.user_id', 'subscriptions.subscription_type_id', 'subscriptions.starting_from', 'subscriptions.expiring_at', 'subscriptions.remarks', 'subscriptions.created_by', 'subscriptions.created_at', 'users.subscription_number', 'users.email', 'users.pan', 'users.aadhaar', 'subscription_types.title', 'subscription_types.duration_type', 'subscription_types.duration', 'subscription_types.amount'])
            ->join('users', 'users.id', '=', 'subscriptions.user_id')
            ->join('subscription_types', 'subscription_types.subscription_type_id', '=', 'subscriptions.subscription_type_id')

            ;

    }

    public function getSubscriptionsExpiringWithin($days){

    }

    public function addSubscription(array $subscription){

        $subscriptionObj = Subscription::create($subscription);

        return $subscriptionObj;
    }

    public function editSubscription(int $subscriptionId, array $subscription){

        $subscriptionObj = Subscription::findOrFail($subscriptionId);
        $subscriptionObj->update($subscription);
        return $subscriptionObj;
    }

    public function deleteSubscription(int $subscriptionId){

        $subscription = Subscription::findOrFail($subscriptionId);
        $subscription->delete();
    }

    public function activateSubscription(int $orderId, User $user, array $details){

        $order = Order::findOrFail($orderId);
        // BELOW LINEs IS SAVEING OTHER INFO COMING IN DETIALS LIKE PAYMENTID, TRANSATIONID ETC
        $order->invoice_no      =   (int)Order::max('invoice_no') + 1;
        $order->MerchantRefNo   =   $details['MerchantRefNo'];
        $order->PaymentID       =   $details['PaymentID'];
        $order->RequestID       =   $details['RequestID'];
        $order->TransactionID   =   $details['TransactionID'];
        $order->paymentStatus   =   $details['paymentStatus'];
        $order->Response        =   json_encode($details);
        $order->save();

        $subscription_type_id = $order->subscription_type_id;

        $subscriptionId = $this->grantSubscription($subscription_type_id, $user);

        $subscription = $this->getSubscriptionById($subscriptionId);

        $file = $this->createInvoice($order->user_id, $order, $subscription, $details);

        $durationTypes  =   $this->_subscriptionTypeService->getDurationTypeOptions();

        //$user->setMailRecipients(config("subscription_config.invoice.address", 'invoice@livingbeond.in'));
        event(new SubscriptionActivatedEvent($user, [
            SubscriptionActivatedEvent::DATA_SUBSCRIPTION_ACTIVATION => $subscription->starting_from,
            SubscriptionActivatedEvent::DATA_SUBSCRIPTION_EXPIRE => date('d/m/Y', strtotime($subscription->expiring_at)),
            SubscriptionActivatedEvent::DATA_DURATION_TYPE => $durationTypes[$subscription->duration_type],
            SubscriptionActivatedEvent::DATA_DURATION => $subscription->duration,
            SubscriptionActivatedEvent::DATA_SUBSCRIBER_ID    =>   $user->subscription_number,
            SubscriptionActivatedEvent::DATA_ATTACHMENT => $file,
            SubscriptionActivatedEvent::DATA_ATTACHMENT_NAME => 'invoice.pdf',
            SubscriptionActivatedEvent::DATA_CC_ADMIN   =>  config("subscription_config.invoice.address", 'invoice@livingbeond.in'),
            SubscriptionActivatedEvent::DATA_TNC_URL    =>  route('tnc'),
            SubscriptionActivatedEvent::DATA_FAQ_URL     =>  route('faq'),
            SubscriptionActivatedEvent::DATA_INVOICE_NO =>  $order->invoice_no
        ]));
        //$user->resetMailRecipients();

        Mail::send('sales.orders.payment_success_mail',[
            SubscriptionActivatedEvent::DATA_SUBSCRIPTION_ACTIVATION => $subscription->starting_from,
            SubscriptionActivatedEvent::DATA_SUBSCRIPTION_EXPIRE => date('d/m/Y', strtotime($subscription->expiring_at)),
            'user_name' =>  $user->name,
            'duration_type' => $durationTypes[$subscription->duration_type],
            'duration' => $subscription->duration,
            SubscriptionActivatedEvent::DATA_SUBSCRIBER_ID    =>   $user->subscription_number,
            SubscriptionActivatedEvent::DATA_TNC_URL    =>  route('tnc'),
            SubscriptionActivatedEvent::DATA_FAQ_URL     =>  route('faq'),
            SubscriptionActivatedEvent::DATA_INVOICE_NO =>  $order->invoice_no
        ], function($message) use ($user, $order, $file){
            $message->to($user->email);
            $message->subject('ORDER REF NO. '.$order->order_id. ' – SUBSCRIPTION CONFIRMATION');
            $message->bcc(config("subscription_config.invoice.address", 'invoice@livingbeond.in'));
            $message->attach($file, [
                'mime' => 'application/pdf',
                'name'   => 'invoice.pdf'
            ]);
        });




        return $subscription;
    }

    public function grantSubscription(int $subscription_type_id, User $user) : int{
        $subscription = new Subscription();
        $subscription->subscription_type_id = $subscription_type_id;
        $subscription->user_id = $user->id;
        $subscription->starting_from = date(Subscription::DATE_FORMAT);
        $subscription->expiring_at = $this->calculateExpiringAt($subscription_type_id, $user->id);
        $subscription->remarks = '';
        $subscription->created_by = $user->id;
        $subscription->save();


        //check to take care if user already have subscription number (renewal case)
        if(!$user->subscription_number)
        {
            $modified_id    =   (6-strlen($user->id))?str_repeat('0',6-strlen($user->id)).$user->id:$user->id;
            // above code adds 0 before digits which are less than 100000
            $subscription_number    =   date('Ymd').$modified_id.mt_rand(0,9);
            $user->subscription_number  =   $subscription_number;
            $user->save();
        }

        // if user optedOut then again optIn him/her
        $user->optout   =   0;
        $user->save();

        $this->_authorizationService->assignRoleToUser($user->id, UserRole::ROLE_SUBSCRIBER);

        return $subscription->subscription_id;
    }

    protected function calculateExpiringAt($subscription_type_id, int $user_id=NULL){

        $remaining  =   NULL;
        if($user_id)
        {
            $remaining =   Subscription::select(DB::raw('max(expiring_at) as remaining'))
                            ->where('user_id', $user_id)
                            ->where('expiring_at', '>=', date(Subscription::DATE_FORMAT))
                            ->first();
            $remaining = $remaining->remaining ? $remaining->remaining : NULL;
        }

        $subscriptionType = SubscriptionPlan::findOrFail($subscription_type_id);
        $durationType = $subscriptionType->duration_type;
        $duration = $subscriptionType->duration;
        $expiringAt = '';

        switch ($durationType) {
            case SubscriptionTypeService::DURATION_TYPE_YEAR:
                $expiringAt = $remaining ? date(Subscription::DATE_FORMAT, strtotime("$duration years", strtotime($remaining))) : date(Subscription::DATE_FORMAT, strtotime("$duration years -1 day"));
                break;
            case SubscriptionTypeService::DURATION_TYPE_MONTH:
                $expiringAt = $remaining ? date(Subscription::DATE_FORMAT, strtotime("$duration months", strtotime($remaining))) : date(Subscription::DATE_FORMAT, strtotime("$duration months -1 day"));
                break;
            case SubscriptionTypeService::DURATION_TYPE_DAY:
                $expiringAt = $remaining ? date(Subscription::DATE_FORMAT, strtotime("$duration days", strtotime($remaining))) : date(Subscription::DATE_FORMAT, strtotime("$duration days -1 day"));
        }

        return date(Subscription::DATE_FORMAT,strtotime ($expiringAt));
    }

    protected function createInvoice($userId, $order, $subscription, $details){

        $user   = User::findOrFail($userId);

        $durationTypes  =   $this->_subscriptionTypeService->getDurationTypeOptions();

        $path = storage_path('app/public'.DIRECTORY_SEPARATOR);
        $file = $path . 'subscription_activated_' . $userId . '.pdf';

        $pdf = App::make('dompdf.wrapper');
        $pdf->loadView('sales.orders.invoice', ['subscription' =>  $subscription, 'user'  =>  $user, 'order' => $order, 'duration_types'   =>  $durationTypes, 'details' => $details])
            //->setPaper('a4', 'portrait')
            ->save($file)
        ;

        return $file;
    }
}