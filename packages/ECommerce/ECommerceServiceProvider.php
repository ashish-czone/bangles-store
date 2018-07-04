<?php

namespace Czone\ECommerce;

use Czone\ECommerce\Cart\CartServiceProvider;
use Czone\ECommerce\Catalog\CatalogServiceProvider;
use Czone\ECommerce\Catalog\Models\Product;
use Czone\ECommerce\Checkout\CheckoutServiceProvider;
use Czone\ECommerce\Customers\CustomerServiceProvider;
use Czone\ECommerce\Dashboard\DashboardServiceProvider;
use Czone\ProductImport\Classes\ProductImporter;
use Czone\ProductImport\ProductImportServiceProvider;
use Czone\Sales\SalesServiceProvider;
use Czone\Subscriptions\SubscriptionServiceProvider;
use Czone\Tax\TaxServiceProvider;
use Illuminate\Database\Eloquent\Relations\Relation;

class ECommerceServiceProvider extends \Illuminate\Support\ServiceProvider
{

    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot(){
        $this->app->register(CatalogServiceProvider::class);
        $this->app->register(CartServiceProvider::class);
        $this->app->register(CheckoutServiceProvider::class);
        $this->app->register(DashboardServiceProvider::class);
        $this->app->register(SalesServiceProvider::class);
        $this->app->register(TaxServiceProvider::class);
        $this->app->register(CustomerServiceProvider::class);
        $this->app->register(SubscriptionServiceProvider::class);
	    $this->app->register(ProductImportServiceProvider::class);
    }
}