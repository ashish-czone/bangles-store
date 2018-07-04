<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 09/01/18
 * Time: 7:27 PM
 */

namespace Czone\ECommerce\Catalog\Models;


use Czone\Core\Media\Models\Media;
use Czone\Core\Media\Traits\HasMediaAttributes;
use Czone\Core\Position\Traits\PositionTrait;

class ProductImage extends \Eloquent
{
    use HasMediaAttributes, PositionTrait;

    public $positionGroup = ['product_id'];

    protected $fillable = ['file', 'position', 'product_id', 'alt'];

    protected $rules = [
        'file' => 'required|max:500',
        'position' => 'required',
        'product_id' => 'required|numeric',
	    'file_metadata' =>  'max:255',
	    'file_thumbnails'   =>  'max:3000',
	    'file_size'     =>  'max:255',
	    'alt'   =>  'max:255'
    ];

    protected $attributes = [
        'position' => 1
    ];


    const MEDIUM = 'MEDIUM';
    const SMALL = 'SMALL';
    const LARGE = 'LARGE';


    protected $thumbnailConfigs = [
        'MEDIUM' => [
            'width' => 250,
            'height' => 250
        ],
        'SMALL' => [
            'width' => 100,
            'height' => 100
        ],
        'LARGE' => [
            'width' => 500,
            'height' => 500
        ]
    ];

    protected static function boot(){
        parent::boot();
        static::deleted(function (ProductImage $productImage){
            $productImage->variants()->update(['product_image_id' => null]);
        });

    }

	/**
	 * @param \Eloquent $model
	 *
	 * @return \Illuminate\Config\Repository|mixed
	 */

    public static function imageUrl($imageUrl)
	{
		/**
		 *  $model can be Product or ProductVariant Obj
		 */
		$url = config('catalog.default_image_url');

		return $imageUrl ?: $url;
	}

    public function product(){
        return $this->belongsTo(Product::class);
    }

    public function variants(){
        return $this->hasMany(ProductVariant::class);
    }

    public function getMediaColumns(): array
    {
        return ['file' => self::MEDIA_TYPE_IMAGE];
    }
}