<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 04/11/17
 * Time: 11:37 AM
 */

namespace Czone\Core\Ratings\Traits;



use Illuminate\Database\Eloquent\Relations\Relation;

trait RateableOnCriteria
{

    public function avgCriteriaRatings():Relation{
        $this->append('avg_criteria_ratings_indexed');
        return $this->ratings()
            ->join("rating_rows", "rating_rows.rating_id", "=", "ratings.rating_id")
            ->selectRaw("ROUND(AVG(rating_rows.rating), 1) as avg_criteria_rating,criteria,rateable_id,rateable_type")
            ->groupBy('criteria', 'rateable_id', 'rateable_type')
            ;
    }

    public function getAvgCriteriaRatingsAttribute(){
        return $this->getRelationValue('avgCriteriaRatings');
    }

    public function getAvgCriteriaRatingsIndexedAttribute(){
        return $this->getRelationValue('avgCriteriaRatings')->keyBy('criteria');
    }
}