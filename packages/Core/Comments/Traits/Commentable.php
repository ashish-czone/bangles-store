<?php

namespace Czone\Core\Comments\Traits;

use Czone\Core\Comments\Models\Comment;

trait Commentable
{

    public function comments(){
        /**
         * @var $this \Eloquent
         */
        return $this->hasMany(Comment::class);
    }
}