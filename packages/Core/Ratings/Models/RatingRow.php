<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 04/11/17
 * Time: 11:11 AM
 */

namespace Czone\Core\Ratings\Models;


class RatingRow extends \Eloquent
{
    public $primaryKey = 'rating_row_id';

    public $timestamps = false;

    public $fillable = ['rating', 'criteria', 'rating_id'];

    public function rating(){
        return $this->belongsTo(Rating::class, 'rating_id', 'rating_id');
    }
}