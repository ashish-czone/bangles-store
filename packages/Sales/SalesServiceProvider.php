<?php

namespace Czone\Sales;


use Czone\Core\Api\Module;
use Czone\Core\Api\ModuleRegistry;
use Czone\Core\Api\Utils;
use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Masters\Masters;
use Czone\Core\Settings\Settings;
use Czone\Core\Users\Models\User;
use Czone\Sales\Events\OrderCancelled;
use Czone\Sales\Events\OrderRefunded;
use Czone\Sales\Events\OrderShipped;
use Czone\Sales\Events\PaymentSuccess;
use Czone\Sales\Models\Invoice;
use Czone\Sales\Models\Order;
use Czone\Sales\Models\PaymentGateway;
use Czone\Sales\Models\PaymentMethod;
use Czone\Sales\Models\Transaction;
use Czone\Sales\Policies\OrderPolicy;
use Czone\Sales\Policies\PaymentGatewayPolicy;
use Czone\Sales\Policies\PaymentMethodPolicy;
use Czone\Sales\Subscribers\NotificationSubscriber;
use Czone\Shipments\Models\Shipment;
use Czone\Subscriptions\Models\Subscription;
use Czone\Theme\Menus\Menus;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class SalesServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
    	\Gate::policy(Order::class, OrderPolicy::class);
	    \Gate::policy(PaymentMethod::class, PaymentMethodPolicy::class);

		\Gate::policy(PaymentGateway::class, PaymentGatewayPolicy::class);


        $this->mergeConfigFrom(
            __DIR__.'/config/sales.php', 'sales'
        );

        $this->loadRoutesFrom(__DIR__.'/routes.php');

        $this->loadViewsFrom(__DIR__.'/views', 'sales');

        $this->loadMigrationsFrom(__DIR__.'/migrations');

        \Event::listen(PaymentSuccess::class, function (PaymentSuccess $event) {
            $event->transaction->raw_data = $event->data;
            $event->transaction->status = Transaction::STATUS_COMPLETED;
            $event->transaction->save();
            if(config('sales.autogenerate_invoice_upon_payment')){
                $invoice = app(Invoice::class);
                $invoice->order_id = $event->transaction->order->id;
                $invoice->transaction_id = $event->transaction->id;
                $invoice->save();
            }
            $event->transaction->order->payment_status = Order::STATUS_PAYMENT_PAID;
            $event->transaction->order->save();

            $event->transaction->order->onPaymentReceived($event->data);
        });

        \Event::listen('get_user_roles', function (User $user){
            return Subscription::getActiveSubscriptionTypes($user->getKey());
        });

        Relation::morphMap([
            Order::class,
	        PaymentMethod::class
        ]);

	    \Event::subscribe(NotificationSubscriber::class);
	    Menus::addMenuSegment(2, 'sales::orders.menu');

	    Permissions::register('sales', SalesConstants::getPermissions());

	    //Settings::addSegment('Payment Methods', 'sales::elements.payment_method_settings');

	    $gateways = PaymentGatewayCollection::getGateways();
	    $collect = [];
	    foreach ($gateways as $key=>$gateway)
	    {
			$collect[] = [
				'title' =>  $key,
				'url'   =>  $gateway::getSettingsUrl(),
				'match' => $gateway::getMatchUrl(),
				'permissionAlias'    => \Czone\Sales\SalesConstants::PERM_PAYMENT_GATEWAY_SETTINGS
			];
	    }

	    Settings::addSegment('Payment Methods',  $collect);

	    Masters::addMasterSegment(6, Masters::makeParams('Payment Providers', url('/admin/sales/payment_methods/index'), 'admin/sales/payment_methods/*', \Czone\Sales\SalesConstants::PERM_PAYMENT_METHODS_VIEW));
    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {

        $module = new Module('sales');
        $module->setNotifications([
            'sales::invoiceGeneratedNotification' => [
                'event' => Utils::getModelEventName('invoices', 'created'),
                'channels' => [
                    'mail' => [
                        'subject' => 'Invoice for your '.config('app.name').' order',
                        'body' => 'sales::emails.invoiceGeneratedNotification',
                        'attachment' => [
                            'template' => 'sales::invoice',
                            'name' => 'invoice.pdf',
                            'mime' => 'application/pdf'
                        ]
                    ]
                ],
                'get_subscribers' => function(Invoice $invoice){
                    return $invoice->order->customer;
                }
            ]
        ]);

	    $module->setNotifications([
		    'sales::orderShippedNotification' => [
			    'event' => 'Order Shipped',
			    'channels' => [
				    'mail' => [
					    'subject' => 'Order Shipped',
					    'body' => 'sales::emails.orderShippedNotification',
					    /*'attachment' => [
						    'template' => 'sales::invoice',
						    'name' => 'invoice.pdf',
						    'mime' => 'application/pdf'
					    ]*/
				    ]
			    ],
			    'get_subscribers' => function(OrderShipped $orderShipped){
				    return $orderShipped->shipment->order->customer;
			    }
		    ]
	    ]);


        ModuleRegistry::addModule('sales', $module);
    }
}
