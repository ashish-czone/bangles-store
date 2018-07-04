<?php

namespace Czone\ECommerce\Catalog\Widgets;

use Czone\ECommerce\Catalog\Models\Product;
use Czone\Theme\Widgets\WidgetContract;

class LatestProductsWidget extends WidgetContract
{

    public function getId()
    {
        return 'catalog::latest_products';
    }

    public function display($options = [], $position = NULL, $id)
    {
        $latestProducts = Product::orderBy('created_at', 'DESC')
	        ->published()
            ->limit($options['limit'])
            ->get();
        return view('catalog::blocks.products_latest', ['products' => $latestProducts, 'options' => $options, 'position' => $position, 'id' => $id]);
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