<?php

namespace Czone\ECommerce\Catalog\Models;

use Czone\Attributes\Traits\HasAttributes;
use Czone\Core\Api\Traits\HasCreatedBy;
use Czone\Core\Media\Models\Media;
use Czone\Core\Position\Traits\PositionTrait;
use Czone\ECommerce\Cart\Traits\Cartable;
use Czone\Sales\Models\Order;
use Czone\Sales\Traits\Orderable;
use Czone\Tax\Models\TaxClass;

class ProductVariant extends \Eloquent
{

    use HasCreatedBy, HasAttributes, PositionTrait, Orderable, Cartable;

    public $positionGroup = ['product_id'];

    protected $appends = ['product_url', 'image', 'formatted_price', 'formatted_compare_at_price'];

	protected $unique = [
		//'sku'
	];

	const VARIANT_TYPE_DEFAULT = 'default';
	const VARIANT_TYPE_NORMAL  = 'normal';

    //Fields
    /**
     * //Valid units are g, kg, oz, and lb. If you don't specify a value for weight_unit, then the shop's default unit of measurement is applied.
     * id, title, created_at, updated_at, quantity, position, price,compare_at_price, product_id, requires_shipping, sku, taxable, weight, weight_unit, product_image_id, position
     */

    protected $fillable = ['title', 'quantity', 'position', 'price','compare_at_price', 'product_id', 'requires_shipping', 'sku', 'weight', 'weight_unit', 'product_image_id', 'tax_class_id', 'type'];


    protected $attributes = [
        'requires_shipping' => 0,
        'title' => 'Default title',
        'quantity' => 1,
        'position' => 1,
	    'type'   =>  NULL
    ];

    protected $rules = [
	    'title' => 'sometimes|required|max:190',
	    'sku' => 'nullable|max:190',
	    'metafields_title'  =>  'max:255',
	    'metafields_description'    =>  'max:10000',
	    'description' => 'max:10000',
	    'price' => 'required|min:0|numeric',
	    'compare_at_price' => 'numeric|min:0|nullable',
	    'weight'    =>  'numeric|min:0|nullable',
	    'quantity'  =>  'numeric|min:0|nullable'
    ];


    public static function boot(){
        parent::boot();
        //Uncomment below code if we need to update product price from MIN(variant.price)
        /*static::saved(function (ProductVariant $variant){
            if($variant->isDirty('price')){
                $price = ProductVariant::where('product_id', $variant->product_id)
                    ->min('price')
                    ;
                $variant->product->price = $price;
                $variant->product->save();
            }
        });
        static::deleted(function (ProductVariant $variant){
            $price = ProductVariant::where('product_id', $variant->product_id)
                ->min('price')
            ;
            $variant->product->price = $price;
            $variant->product->save();

        });*/
        static::deleted(function (ProductVariant $productVariant){
            $productVariant->attributeValuesRef->each->delete();
        });
    }

    public function product(){
        return $this->belongsTo(Product::class);
    }

    public function getImageAttribute(){
        if($this->product_image_id){
            return $this->productImage()->first();
        }else{
        	// in case of delete parent relation creates problem thats why if exists the return otherwise null
        	if($this->product)
	        {
		        return $this->product->image;
	        }
            return '';
        }
    }

    public function productImage()
    {
    	return $this->belongsTo(Media::class);
    }

    public function taxClass()
    {
    	return $this->belongsTo(TaxClass::class);
    }

    public function onPaymentReceived(Order $order)
    {
        // TODO: Implement onPaymentReceived() method.
    }

    public function getProductUrlAttribute(){
        return route('product.view', $this->product?$this->product->slug:'');
    }

	public function getFormattedCompareAtPriceAttribute(){
		return config('catalog.currency_symbol').number_format($this->compare_at_price, config('catalog.currency_decimals'));
	}

    public function getFormattedPriceAttribute(){
        return config('catalog.currency_symbol').number_format($this->price, config('catalog.currency_decimals'));
    }
}