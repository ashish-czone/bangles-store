<?php
namespace Czone\ECommerce\Catalog;

class CatalogHelper
{

    public static function productDetailLinkTarget(){
        return 'target="_blank"';
    }

    public static function getFormattedPrice($price)
    {
	    return config('catalog.currency_symbol').number_format($price, config('catalog.currency_decimals'));
    }

}