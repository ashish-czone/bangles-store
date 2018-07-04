<?php

namespace Czone\Core\Ratings\Traits;

use Czone\Core\Ratings\Models\Rating;
use Illuminate\Database\Eloquent\Relations\Relation;

trait Rateable
{

    use RateableOnCriteria;

    public static function bootRateable(){
        static::deleted(function (\Eloquent $model){
            $model->ratings->each->delete();
        });
    }

    public function ratings()
    {
        return $this->morphMany(Rating::class, 'rateable');
    }


    public function averageRating():Relation
    {
        return $this->ratings()
            ->selectRaw('ROUND(AVG(rating),1) as avg_rating,rateable_id, rateable_type')
            ->groupBy('rateable_id', 'rateable_type')

            ;
    }


    public function ratingPercent():Relation
    {
        $max = $this->getMaxRating();
        return $this->ratings()
            ->selectRaw("ROUND(SUM(rating)/NULLIF(((COUNT(*)*$max)/100),0)) as rating_percent,rateable_id, rateable_type")
            ->groupBy('rateable_id', 'rateable_type')
            ;
    }

    public function getAverageRatingAttribute()
    {
        return $this->averageRating()->get();
    }

    public function getRatingPercentAttribute()
    {
        return $this->ratingPercent()->get();
    }


    abstract protected function getMaxRating():int ;
}