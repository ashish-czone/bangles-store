<?php

namespace Czone\Core\Api\Events;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class DayStartedEvent
{

    protected $date;

    public function __construct(Carbon $date)
    {
        $this->date = $date;
    }

    public function getDate():Carbon{
        return $this->date;
    }



}