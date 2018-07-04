<?php

namespace Czone\Credits\Models;


use Czone\Core\Users\Models\User;

class CreditLog extends \Czone\Credits\Models\Generated\CreditLog
{

    public $timestamps = true;
    //user_id, credits, created_at

    protected $casts = [
        'user_id' => 'reference.users',
        'credits'   =>  'integer'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}