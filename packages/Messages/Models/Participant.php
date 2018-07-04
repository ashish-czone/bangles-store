<?php

namespace Czone\Messages\Models;


use Carbon\Carbon;
use Czone\Core\Api\Traits\HasCompositeKey;
use Czone\Core\Users\Models\User;
use Illuminate\Database\Eloquent\SoftDeletes;

class Participant extends \Czone\Messages\Models\Generated\Participant
{

    use HasCompositeKey;

	protected $attributes = [
		'deleted' => 0
	];

    public function __construct()
    {
        $this->attributes['last_read'] = Carbon::now()->subMonth(1);
        parent::__construct($this->attributes);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function thread(){
        return $this->belongsTo(Thread::class);
    }

    protected function getCompositeKeyColumns(): array
    {
        return ['thread_id', 'user_id'];
    }
}