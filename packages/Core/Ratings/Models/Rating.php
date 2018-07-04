<?php

namespace Czone\Core\Ratings\Models;

use Czone\Core\Api\Traits\HasCreatedBy;
use Czone\Core\Users\Models\User;

class Rating extends \Eloquent
{
    use HasCreatedBy;

    protected $table = 'ratings';
    protected $primaryKey = 'rating_id';

    //public $perPage = 1;

    protected $rules = [
      'ratings' => 'required|array'
    ];

	protected $casts    =   [
		'user_id'   =>  'integer'
	];

    protected $appends = ['rating_rows_indexed'];
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    public $fillable = ['rating', 'rating_text', 'rateable_id', 'rateable_type', 'user_id', 'rated_for_id', 'rated_for_type', 'comment'];

    public static function boot(){
        parent::boot();
        static::deleted(function (Rating $model){
            $model->rating_rows->each->delete();
        });
    }

    public function rated_for()
    {
        return $this->morphTo();
    }

    public function rateable(){
        return $this->morphTo();
    }

    public function rating_rows(){
        $this->append('rating_rows_indexed');
        return $this->hasMany(RatingRow::class, 'rating_id', 'rating_id');
    }

    public function getRatingRowsIndexedAttribute(){
        return $this->getRelationValue('rating_rows')->keyBy('criteria');
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}