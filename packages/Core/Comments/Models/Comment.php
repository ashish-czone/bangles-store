<?php

namespace Czone\Core\Comments\Models;

use Czone\Core\Api\Traits\HasCreatedBy;
use Eloquent;

class Comment extends Eloquent
{
    use HasCreatedBy;

    protected $table    =   "comments";
    protected $primaryKey   =   "id";

    protected $fillable =   ['commentable_id', 'commentable_type', 'comment', 'user_id'];

	protected $casts    =   [
		'user_id'   =>  'integer'
	];

	protected $rules = [
		'commentable_id' => 'required',
		'commentable_type'=> 'required',
	];


    public function commentable()
    {
        return $this->morphTo();
    }


}