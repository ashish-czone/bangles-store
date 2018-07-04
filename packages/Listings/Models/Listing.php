<?php

namespace Czone\Listings\Models;

use Czone\Core\Api\Traits\HasCreatedBy;
use Czone\Core\Media\Models\Media;
use Czone\Core\Media\Traits\HasMedia;
use Czone\Core\Ratings\Models\Rating;
use Czone\Core\Reports\Traits\Reportable;
use Czone\Core\Users\Models\User;
use Czone\Core\Watches\Traits\Watchable;
use Czone\Messages\Traits\Threadable;

class Listing extends \Czone\Listings\Models\Generated\Listing
{

    use Watchable, HasMedia, Threadable, HasCreatedBy, Reportable;

    public $timestamps = true;

    const STATUS_OPEN = 'open';
    const STATUS_CLOSED = 'closed';
    const STATUS_COMPLETED = 'completed';

    //protected $addressColumns = ['origin', 'destination'];


    protected $saveRelations = ['categories', 'media'];

    protected $rules = [
        'title' => 'required',
        'categories' => 'required|array|min:1',
        //'origin'    =>  'required',
        //'destination'   =>  'required'
    ];


    public static function boot()
    {
        parent::boot();
        static::deleted(function (\Eloquent $model){
            $model->categories()->detach();
        });
    }

    public function media()
    {
        return $this->morphMany(Media::class, 'uploadable');
    }


    public function categories(){
        return $this->belongsToMany(ListingCategory::class, 'listings_categories_ref', 'listing_id', 'listing_category_id');
    }


    public function user(){
        return $this->belongsTo(User::class);
    }

    public function getStatusOptions(){
        return [
            static::STATUS_OPEN => 'Open',
            static::STATUS_CLOSED => 'Closed',
            static::STATUS_COMPLETED => 'Completed'
        ];
    }

}