<?php

namespace Czone\Messages\Models;

use Czone\Core\Users\Models\User;
use Illuminate\Database\Eloquent\Builder;

class Thread extends \Czone\Messages\Models\Generated\Thread
{

    public $timestamps = true;

    protected $with = ['threadable'];

    public static function boot(){
        parent::boot();
        static::deleted(function (Thread $model){
            $model->messages->each->delete();
            $model->participants->each->delete();
        });
    }


    public function threadable(){
        return $this->morphTo();
    }

    public function participants(){
        return $this->hasMany(Participant::class, 'thread_id', 'thread_id');
    }

    public function messages(){
        return $this->hasMany(Message::class, 'thread_id', 'thread_id');
    }

    public function lastMessage(){
        return $this->hasOne(Message::class, 'thread_id', 'thread_id')
            ->orderBy('messages.created_at', 'DESC')
            ;
    }

    public function scopeOwner(Builder $builder, User $user){
        return $this->whereHas('participants', function ($query) use($user){
            $query->where('participants.user_id', $user->getKey());
        });
    }


    public function canViewResource(User $user){
        return $this->isOwner($user);
    }


}