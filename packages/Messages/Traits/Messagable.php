<?php

namespace Czone\Messages\Traits;


use Czone\Messages\Models\Message;
use Czone\Messages\Models\Thread;
use Illuminate\Database\Eloquent\Builder;

trait Messagable
{

    public static function bootMessagable(){
        static::deleted(function (\Eloquent $model){
            $model->messages->each->delete();
        });
    }

    /**
     * Message relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     *
     * @codeCoverageIgnore
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }



    public function scopeThreadsWithLatestMessageForInbox(Builder $builder){

        return $this->threads()

            ->whereHas('messages', function ($query){
                $query->where('messages.user_id', '<>', $this->getKey());
            })
	        ->whereHas('participants', function ($query){
		        $query->where('participants.deleted', '<>', 1);
		        $query->where('participants.user_id', $this->getKey());
	        })


            //->groupBy('threads.thread_id')
            //->orderBy(\DB::raw('MAX(messages.created_at)'), 'DESC')

            ;
    }

    public function scopeThreadsWithLatestMessageForOutbox(Builder $builder){

        return $this->threads()
            ->with(['threadable', 'lastMessage' => function($query){
                $query->where('messages.user_id', '=', $this->getKey());
            }])
            ->whereDoesntHave('messages', function ($query){
                $query->where('messages.user_id', '=', $this->getKey());
            })
            //->groupBy('threads.thread_id')
            //->orderBy(\DB::raw('MAX(messages.created_at)'), 'DESC')

            ;
    }

    public function scopeThreadsWithLatestMessage(Builder $builder){

        return $this->threads()

            //->groupBy('threads.thread_id')
            //->orderBy(\DB::raw('MAX(messages.created_at)'), 'DESC')
            ;
    }

    /**
     * Thread relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     *
     * @codeCoverageIgnore
     */
    public function threads()
    {
        return $this->belongsToMany(
            Thread::class,
            'participants',
            'user_id',
            'thread_id'
        );
            //->orderBy('threads.updated_at', 'DESC');
    }

}
