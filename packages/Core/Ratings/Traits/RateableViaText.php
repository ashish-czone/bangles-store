<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 03/11/17
 * Time: 12:15 PM
 */

namespace Czone\Core\Ratings\Traits;


use Carbon\Carbon;
use Czone\Core\Ratings\Models\Rating;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Collection;

trait RateableViaText
{
    use RateableOnCriteria;

    public static function bootRateableViaText(){
        static::deleted(function (\Eloquent $model){
            $model->ratings->each->delete();
        });
    }

    public function ratings()
    {
        return $this->morphMany(Rating::class, 'rateable');
    }

    public function ratingPercents(Carbon $from = null, $relation = 'rating_percents'):Relation
    {
        $this->append($relation.'_indexed');
        $quantity = "SELECT COUNT(*) FROM ratings as r WHERE r.rateable_id = ratings.rateable_id AND r.rateable_type = ratings.rateable_type";
        if($from){
            $quantity .= ' AND created_at > \''. $from->toDateTimeString().'\'';
        }

        $query = $this->ratings()
            ->selectRaw("ROUND(COUNT(*)/NULLIF((($quantity) / 100), 0)) as percent, rating_text,rateable_id,rateable_type, rated_for_type")
            ->groupBy('rating_text', 'rateable_id', 'rateable_type', 'rated_for_type')
        ;
        if($from){
            $query->where('created_at', '>', $from->toDateTimeString());
        }
        return $query;
    }

    public function monthRatingPercents():Relation
    {
        return $this->ratingPercents(Carbon::now()->subMonth(1), 'month_rating_percents');
    }

    public function sixMonthRatingPercents():Relation
    {
        return $this->ratingPercents(Carbon::now()->subMonth(6), 'six_month_rating_percents');
    }

    public function yearRatingPercents():Relation
    {
        return $this->ratingPercents(Carbon::now()->subYear(1), 'year_rating_percents');
    }

    public function getMonthRatingPercentsIndexedAttribute():Collection
    {
        return $this->getRelationValue('monthRatingPercents')->keyBy(function ($item) {
            return $item['rating_text'].'_'.$item['rated_for_type'];
        });
    }

    public function getSixMonthRatingPercentsIndexedAttribute():Collection
    {
        return $this->getRelationValue('sixMonthRatingPercents')->keyBy(function ($item) {
            return $item['rating_text'].'_'.$item['rated_for_type'];
        });
    }

    public function getYearRatingPercentsIndexedAttribute():Collection
    {
        return $this->getRelationValue('yearRatingPercents')->keyBy(function ($item) {
            return $item['rating_text'].'_'.$item['rated_for_type'];
        });
    }
    // eager loading
    /*
     * $products = Product::with('ratingCounts')->get();
    $product->first()->ratingCounts; // '82.200' | null
    */

    public function ratingCounts(Carbon $from = null, $relation = 'rating_counts'):Relation
    {
        $this->append($relation.'_indexed');
        $query = $this->ratings()
            ->selectRaw('count(*) as count, rating_text,rateable_id,rateable_type,rated_for_type')
            ->groupBy('rating_text', 'rateable_id', 'rateable_type', 'rated_for_type')
            ;
        if($from){
            $query->where('created_at', '>', $from->toDateTimeString());
        }

        return $query;
    }

    /**
     * lazy loading via dynamic property
    $product = Product::first()
    $product->avgRating; // '82.200' | null
     */
    public function getRatingCountsAttribute():Collection
    {
        return $this->getRelationValue('ratingCounts');
    }

    public function getRatingCountsIndexedAttribute(){
        return $this->getRelationValue('ratingCounts')->keyBy(function ($item) {
            return $item['rating_text'].'_'.$item['rated_for_type'];
        });
    }

    public function monthRatingCounts():Relation
    {
        return $this->ratingCounts(Carbon::now()->subMonth(1), 'month_rating_counts');
    }

    public function sixMonthRatingCounts():Relation
    {
        return $this->ratingCounts(Carbon::now()->subMonth(6), 'six_month_rating_counts');
    }

    public function yearRatingCounts():Relation
    {
        return $this->ratingCounts(Carbon::now()->subYear(1), 'year_rating_counts');
    }

    public function getMonthRatingCountsIndexedAttribute():Collection
    {
        return $this->getRelationValue('monthRatingCounts')->keyBy(function ($item) {
            return $item['rating_text'].'_'.$item['rated_for_type'];
        });
    }

    public function getSixMonthRatingCountsIndexedAttribute():Collection
    {
        return $this->getRelationValue('sixMonthRatingCounts')->keyBy(function ($item) {
            return $item['rating_text'].'_'.$item['rated_for_type'];
        });
    }

    public function getYearRatingCountsIndexedAttribute():Collection
    {
        return $this->getRelationValue('yearRatingCounts')->keyBy(function ($item) {
            return $item['rating_text'].'_'.$item['rated_for_type'];
        });
    }
    
    /**
     * lazy loading via dynamic property
    $product = Product::first()
    $product->avgRating; // '82.200' | null
     */
    public function getRatingPercentsAttribute():Collection
    {
        return $this->getRelationValue('ratingPercents');
    }

    public function getRatingPercentsIndexedAttribute(){
        return $this->getRelationValue('ratingPercents')->keyBy(function ($item) {
            return $item['rating_text'].'_'.$item['rated_for_type'];
        });
    }
}

