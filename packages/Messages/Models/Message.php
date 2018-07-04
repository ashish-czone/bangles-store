<?php

namespace Czone\Messages\Models;


use Czone\Core\Users\Models\User;
use Czone\Messages\Scopes\ScopeOnlyPublic;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use Czone\Core\Reports\Traits\Reportable;

class Message extends \Czone\Messages\Models\Generated\Message
{

    use Reportable;

    public $timestamps = true;

    protected $fillable =   ["body"];

    protected $touches = ['thread'];

    protected $with = ['user'];

    protected $rules = [
        'body' => 'required',
    ];

    public function thread(){
        return $this->belongsTo(Thread::class, 'thread_id', 'thread_id');
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function ownerOfReportedItem():BelongsTo
    {
        return $this->user();
    }
}