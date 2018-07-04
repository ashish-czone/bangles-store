<?php

namespace Czone\ECommerce\Catalog\Widgets;

use Czone\ECommerce\Catalog\Models\Product;
use Czone\Theme\Widgets\WidgetContract;

class FeaturedProductsWidget extends WidgetContract
{

    public function getId()
    {
        return 'catalog::featured_products';
    }

    public function display($options = [], $position = NULL, $id)
    {
        $featuredProducts = Product::withAllTags(['featured'])
	        ->published()
            ->limit($options['limit'])
            ->get();
        //dd($featuredProducts->toArray());
        return view('catalog::blocks.products_featured', ['products' => $featuredProducts, 'options' => $options, 'title' => 'Featured Products', 'id' => $id]);
    }

    public function settingsForm($edit = false, $options = [])
    {
        $fields = [];
        $fields[] = \BsForm::text('options[limit]', 'Number of products', $edit?null:10);

        return $fields;
    }

    public function validationRules() {
	    return ['limit' => 'required|numeric|max:100'];
    }
}