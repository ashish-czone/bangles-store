<?php
Route::group(['middleware' => ['web', 'area:customer']], function (){
    Route::bind('product', function($value) {
        return \Czone\ECommerce\Catalog\Models\Product::where('slug', $value)->first();
    });
    Route::bind('category', function($value) {
        return \Czone\ECommerce\Catalog\Models\ProductCategory::where('slug', $value)->first();
    });

	\Route::get('/category/{category}', ['as' => 'category.view', 'uses' => \Czone\ECommerce\Catalog\Controllers\ProductsController::class.'@userCategoryView']);

    Route::get('/product/{product}', ['as' => 'product.view', 'uses' => \Czone\ECommerce\Catalog\Controllers\ProductsController::class.'@userView']);

	Route::get('/product/shortview/{product?}', ['as' => 'product.shortview', 'uses' => \Czone\ECommerce\Catalog\Controllers\ProductsController::class.'@shortView']);

    Route::get('/product-search', ['as' => 'product.search', 'uses' => \Czone\ECommerce\Catalog\Controllers\ProductsController::class.'@userSearch']);

    //Route::get('/category/{category}', ['as' => 'category.view', 'uses' => \Czone\ECommerce\Catalog\Controllers\ProductsController::class.'@userCategoryView']);
    //Route::get('/products/latest', ['as' => 'product.latest', 'uses' => \Czone\ECommerce\Catalog\Controllers\ProductsController::class.'@latestProducts']);
});

Route::group(['prefix' => 'api/catalog'], function (){

    Route::get('/products/latest', ['uses' => \Czone\ECommerce\Catalog\Controllers\Api\ProductsController::class.'@latest']);
    Route::get('/products/featured', ['uses' => \Czone\ECommerce\Catalog\Controllers\Api\ProductsController::class.'@featured']);
    Route::get('/products/index', ['uses' => \Czone\ECommerce\Catalog\Controllers\Api\ProductsController::class.'@listProducts']);
    Route::get('/products/{id}', ['uses' => \Czone\ECommerce\Catalog\Controllers\Api\ProductsController::class.'@viewProduct']);
});

Route::group(['middleware' => ['web', 'auth.admin:admin', \Igaster\LaravelTheme\Middleware\setTheme::class.':'.config('themes.admin_theme')], 'prefix' => 'admin'], function(){

	Route::get('/catalog/products/begin_regenerate_thumbnails', ['as' => 'products.beginRegenThumbnails', 'uses' => \Czone\ECommerce\Catalog\Controllers\ProductsController::class.'@beginRegenerateThumbnails']);

	Route::post('/catalog/products/regenerate_thumbnails', ['as' => 'products.regenThumbnails', 'uses' => \Czone\ECommerce\Catalog\Controllers\ProductsController::class.'@regenerateThumbnails']);
});

// Home > [Post]
\DaveJamesMiller\Breadcrumbs\Facades\Breadcrumbs::register('product.view', function ($breadcrumbs, \Czone\ECommerce\Catalog\Models\Product $product) {
    $breadcrumbs->parent('home');
    $breadcrumbs->push($product->title, route('product.view', $product));
});

\DaveJamesMiller\Breadcrumbs\Facades\Breadcrumbs::register('category.view', function ($breadcrumbs, \Czone\ECommerce\Catalog\Models\ProductCategory $category) {
    $breadcrumbs->parent('home');
    $breadcrumbs->push($category->title, route('category.view', $category));
});