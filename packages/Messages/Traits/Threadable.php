<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 10/10/17
 * Time: 7:31 PM
 */

namespace Czone\Messages\Traits;


use Czone\Messages\Models\Message;
use Czone\Messages\Models\Thread;
use Illuminate\Database\Eloquent\Builder;

trait Threadable
{
    public static function bootThreadable(){
        static::deleted(function (\Eloquent $model){
            $model->threads->each->delete();
        });
    }

    public function threads(){
        return $this->morphMany(Thread::class, 'threadable')
            ->orderBy('threads.updated_at', 'DESC');
    }

    public function scopeThreadOfUser(Builder $builder, $userId){
        return $this->threads()
            ->whereHas('participants', function($query) use($userId){
                $query->where('participants.user_id', $userId);
            })
            ;
    }
}