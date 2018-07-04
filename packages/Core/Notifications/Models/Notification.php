<?php

namespace Czone\Core\Notifications\Models;


class Notification extends \Eloquent
{
    protected $table = 'notifications';

    protected $casts = [
        'data' => 'array'
    ];

}