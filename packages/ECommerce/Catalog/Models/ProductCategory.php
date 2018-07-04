<?php

namespace Czone\ECommerce\Catalog\Models;

use Czone\Core\Api\Traits\HasSlug;
use Czone\Core\Api\Traits\IsHierarchical;
use Czone\Core\Media\Traits\HasMedia;
use Czone\Core\Position\Traits\PositionTrait;

class ProductCategory extends \Eloquent
{
    use IsHierarchical, HasSlug, PositionTrait, HasMedia;

    public $positionGroup = ['parent_id'];

    //Fields
    //id, title, parent_id

    protected $fillable = ['title', 'parent_id', 'status'];

	protected $unique = [
		'title',
		'slug'
	];

	protected $attributes = [
		'status' => self::STATUS_PUBLISHED
	];


    protected $rules = [
        'title' => 'required|max:190',
	    'description'   =>  'max:255'
    ];

    protected $foreignKeys = [
        'parent_id' => ProductCategory::class
    ];

    protected static function boot(){
        parent::boot();
        static::deleted(function (ProductCategory $productCategory){
            $productCategory->products()->detach();
        });

    }

	public static function getStatusOptions()
	{
		return [
			self::STATUS_PUBLISHED    =>  'Published',
			self::STATUS_DRAFT   =>  'Draft'
		];
	}

    public function category_image()
    {
    	return $this->medium()->where('type', static::MEDIA_TYPE_IMAGE);
    }

    public function products(){
        return $this->belongsToMany(Product::class, 'products_categories_ref', 'product_category_id', 'product_id')->withTimestamps();
    }


}