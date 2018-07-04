<?php

namespace Czone\Core\Api\Events;

use Carbon\Carbon;
use Illuminate\Support\Collection;

class ScheduledEvent
{

    protected $interval;

    protected $date;


    public function __construct(Carbon $date, int $interval)
    {
        $this->date = $date;
        $this->interval = $interval;
    }

    public function getDate():Carbon{
        return $this->date;
    }

    public function getInterval(): int {
        return $this->interval;
    }



}