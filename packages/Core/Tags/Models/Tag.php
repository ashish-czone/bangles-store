<?php

namespace Czone\Core\Tags\Models;

use Czone\Core\Api\Traits\HasSlug;
use Czone\ECommerce\Catalog\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class Tag extends \Eloquent
{

    use HasSlug;

	protected $rules    =   [
		'title' =>  'required|max:190',
		'type'  =>  'max:255'
	];

    /**
     * Get all of the posts that are assigned this tag.
     */
    public function products()
    {
        return $this->morphedByMany(Product::class, 'taggable');
    }

    /**
     * @param array|\ArrayAccess $values
     * @param string|null $type
     * @param string|null $locale
     *
     * @return mixed
     */
    public static function findOrCreate($values, string $type = null)
    {
        $tags = collect($values)->map(function ($value) use ($type) {
            if ($value instanceof Tag) {
                return $value;
            }
            return static::firstOrCreate([
                'title' => $value,
                'type' => $type
            ]);
        });
        return is_string($values) ? $tags->first() : $tags;
    }

}