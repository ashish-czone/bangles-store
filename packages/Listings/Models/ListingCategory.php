<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 07/10/17
 * Time: 11:16 AM
 */

namespace Czone\Listings\Models;


use Czone\Core\Media\Traits\HasMediaAttributes;

class ListingCategory extends \Czone\Listings\Models\Generated\ListingCategory
{

    use HasMediaAttributes;

    protected $fillable =   ["title", "file", 'alias'];

    protected $rules = [
        'title' => 'required',
        'alias' =>  'required|unique:listing_categories'
    ];


    public function listings(){
        return $this->belongsToMany(Listing::class, 'listings_categories_ref', 'listing_category_id', 'listing_id');
    }

    public function listingsForSale(){
        return $this->belongsToMany(Listing::class, 'listings_categories_ref', 'listing_category_id', 'listing_id')
            ->where('listings.listing_type', \App\Models\Listing::TYPE_FOR_SALE)
            ;
    }

    public function listingsForShip(){
        return $this->belongsToMany(Listing::class, 'listings_categories_ref', 'listing_category_id', 'listing_id')
            ->where('listings.listing_type', \App\Models\Listing::TYPE_FOR_SHIP)
            ;
    }

    public function getMediaColumns(): array
    {
        return ['file' => static::MEDIA_TYPE_IMAGE];
    }


}