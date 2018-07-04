<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 26/05/18
 * Time: 3:48 PM
 */

namespace Czone\ECommerce\Catalog\Controllers\Api;

use Czone\Attributes\Models\Attribute;
use Czone\ECommerce\Catalog\Models\Product;
use Illuminate\Routing\Controller;

class ProductsController extends \Czone\ECommerce\Catalog\Controllers\ProductsController
{

    public function latest(){
        $products = Product::with('image','variant')->orderBy('created_at', 'DESC')
            ->published()
            ->limit(10)
            ->get();
        return $products;
    }

    public function featured()
    {
        $featuredProducts = Product::withAllTags(['featured'])
            ->with('image','variant')
            ->published()
            ->limit(10)
            ->get();

        return $featuredProducts;
    }

    public function viewProduct($id){
        $product = Product::findOrFail($id);
        $product->published();
        $product->load(['image', 'images', 'variant.attributeValuesRef', 'variants.attributeValuesRef.attributeValue', 'tags', 'categories']);

	    $attributes = Attribute::with(['attributeValues' => function($query) use($product){
		    $query
			    ->whereHas('variants', function ($query) use($product){
				    $query->where('product_id', $product->id);
			    })
			    ->with(['variants' => function ($query) use($product){
				    $query->where('product_id', $product->id);
			    }]);
	    }])

	                           ->get();

	    $product->attrs = $attributes;

        return $product;
    }

    public function listProducts(){
        $sortBy = \Request::input('sortBy', 'created_at');
        $sortDir = \Request::input('sortDir', 'DESC');

        $query = Product::with(['image', 'variant'])
            ->published()
            ->orderBy($sortBy, $sortDir)
        ;

        $query = $this->applyFilters($query);

        $products = $query->paginate();


        return $products;
    }

}