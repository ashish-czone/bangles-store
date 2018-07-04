<?php

namespace Czone\ECommerce\Catalog\Models;

use Czone\Core\Api\Traits\HasCreatedBy;
use Czone\Core\Api\Traits\HasSlug;
use Czone\Core\Api\Traits\UsesFullTextSearch;
use Czone\Core\Media\Models\Media;
use Czone\Core\Media\Traits\HasMedia;
use Czone\Core\Tags\Traits\HasTags;
use Czone\Core\Watches\Traits\Watchable;
use Czone\ECommerce\Cart\Traits\Cartable;
use Czone\Sales\Models\Order;
use Czone\Sales\Traits\Orderable;
use Czone\Tax\Models\TaxClass;

class Product extends \Eloquent
{

    use HasCreatedBy, HasSlug, Watchable,Orderable, UsesFullTextSearch, HasTags, Cartable, HasMedia;


    protected $appends = ['product_url', 'formatted_price', 'formatted_compare_at_price'];

	protected $casts = [
		'weight'    =>  'float'
	];


    //Fields
    /**
     * id, title, description, created_at, updated_at, published_at
     */
    protected $fillable = ['title', 'slug', 'status', 'description', 'quantity', 'price', 'metafields_description', 'metafields_title', 'compare_at_price', 'requires_shipping', 'sku', 'weight', 'weight_unit', 'tax_class_id', 'product_type', 'vendor'];

	protected $adminFillable = ['title', 'slug', 'status', 'description', 'quantity', 'price', 'metafields_description', 'metafields_title', 'metafields_keywords', 'compare_at_price', 'requires_shipping', 'sku', 'weight', 'weight_unit', 'tax_class_id', 'product_type', 'vendor'];

    protected $attributes = [
        'requires_shipping' => 0,
	    'status'    =>  self::STATUS_PUBLISHED
    ];



	const PRODUCT_IMAGE_TYPE_GALLERY = 'gallery';
	const PRODUCT_IMAGE_TYPE_FEATURED= 'featured';

    protected $unique = [
        'title',
	    //'sku'
    ];

    protected $rules = [
        'title' => 'required|max:190',
        'sku' => 'max:190|nullable',
	    'metafields_title'  =>  'max:255',
	    'metafields_description'    =>  'max:10000',
	    'metafields_keywords'   =>  'max:1000',
        'description' => 'max:10000',
        'price' => 'required|numeric|min:0',
        'compare_at_price' => 'numeric|min:0|nullable',
	    'weight'    =>  'numeric|min:0|nullable',
	    'quantity'  =>  'numeric|min:0|nullable'
    ];


    public static $fulltextColumns = ['title', 'slug', 'sku', 'product_type', 'vendor', 'description'];



    protected static function boot(){
        parent::boot();
        static::deleted(function (Product $product){
            $product->variants->each->delete();
            $product->images->each->delete();
            $product->categories()->detach();
        });

    }

    public function categoriesRef(){
        return $this->hasMany(ProductsCategoriesRef::class);
    }

    public function categories(){
        return $this->belongsToMany(ProductCategory::class, 'products_categories_ref', 'product_id', 'product_category_id')->withTimestamps();
    }

	public function taxClass()
	{
		return $this->belongsTo(TaxClass::class);
	}

    public function variants(){
        return $this->hasMany(ProductVariant::class);
    }

    public function variant(){
        return $this->hasOne(ProductVariant::class)->where('type', ProductVariant::VARIANT_TYPE_DEFAULT);
    }

    public function images(){
        return $this->morphMany(Media::class, 'uploadable')->where('type', 'gallery');
    }

    public function image(){
        return $this->morphOne(Media::class, 'uploadable')->where('type', 'featured');
    }

    public function duplicate(){
        $product = $this->replicate();
        $count = Product::where('title', 'LIKE', $this->title.' Copy%')->count();
        $product->title = $product->title.' Copy'.($count+1);
        $product->sku = $product->sku.'-copy'.($count+1);
        $product->save();
        foreach($this->categories as $category)
        {
            $product->categories()->attach($category);
            // you may set the timestamps to the second argument of attach()
        }
        foreach($this->images as $image)
        {
            $product->images()->save($image->replicate());
        }
        foreach($this->variants as $variant)
        {
            $product->variants()->save($variant->replicate());
        }
        return $product;
    }

    public function onPaymentReceived(Order $order)
    {
        // TODO: Implement onPaymentReceived() method.
    }

    public function getProductUrlAttribute(){
        return route('product.view', $this->slug);
    }

    public function getFormattedPriceAttribute(){
        return config('catalog.currency_symbol').number_format($this->price, config('catalog.currency_decimals'));
    }

	public function getFormattedCompareAtPriceAttribute(){
		return config('catalog.currency_symbol').number_format($this->compare_at_price, config('catalog.currency_decimals'));
	}

	public static function getStatusOptions()
	{
		return [
			self::STATUS_PUBLISHED    =>  'Published',
			self::STATUS_DRAFT   =>  'Draft'
		];
	}
}