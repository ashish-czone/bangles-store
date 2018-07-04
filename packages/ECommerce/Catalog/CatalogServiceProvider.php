<?php

namespace Czone\ECommerce\Catalog;

use Czone\Core\Authorization\Classes\Permissions;
use Czone\Core\Settings\Settings;
use Czone\ECommerce\Catalog\Models\Product;
use Czone\ECommerce\Catalog\Models\ProductCategory;
use Czone\ECommerce\Catalog\Models\ProductImage;
use Czone\ECommerce\Catalog\Models\ProductVariant;
use Czone\ECommerce\Catalog\Policies\ProductCategoryPolicy;
use Czone\ECommerce\Catalog\Policies\ProductImagePolicy;
use Czone\ECommerce\Catalog\Policies\ProductPolicy;
use Czone\ECommerce\Catalog\Policies\ProductVariantPolicy;
use Czone\ECommerce\Catalog\Widgets\FeaturedProductsWidget;
use Czone\ECommerce\Catalog\Widgets\LatestProductsWidget;
use Czone\Theme\Menus\Menus;
use Czone\Theme\Widgets\WidgetsRegistry;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class CatalogServiceProvider extends ServiceProvider
{
	public function register()
	{

	}
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
    	\Gate::policy(ProductCategory::class, ProductCategoryPolicy::class);
	    \Gate::policy(Product::class, ProductPolicy::class);
	    \Gate::policy(ProductVariant::class, ProductVariantPolicy::class);
	    \Gate::policy(ProductImage::class, ProductImagePolicy::class);

	    Menus::addMenuSegment(1, 'catalog::products.menu');

	    Permissions::register('catalog', CatalogsConstants::getPermissions());

        $this->loadRoutesFrom(__DIR__.'/routes.php');
        $this->loadViewsFrom(__DIR__ . '/views', 'catalog');
        $this->loadMigrationsFrom(__DIR__.'/migrations');
        $this->mergeConfigFrom(__DIR__.'/config/catalog.php', 'catalog');
        $this->mergeConfigFrom(__DIR__.'/config/products.php', 'products');

        Relation::morphMap([
            Product::class,
            ProductVariant::class,
	        ProductCategory::class
        ]);

        //Settings::addSegment('Catalog', 'catalog::elements.catalog_settings');
        WidgetsRegistry::addWidget(app(FeaturedProductsWidget::class));
        WidgetsRegistry::addWidget(app(LatestProductsWidget::class));
    }
}