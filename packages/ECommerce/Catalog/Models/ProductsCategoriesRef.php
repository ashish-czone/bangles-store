<?php

namespace Czone\ECommerce\Catalog\Models;

class ProductsCategoriesRef extends \Eloquent
{

    protected $table = 'products_categories_ref';



    //Fields
    //id, title
    protected $fillable = ['product_category_id', 'product_id'];


}