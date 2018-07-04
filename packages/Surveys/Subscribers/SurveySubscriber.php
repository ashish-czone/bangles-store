<?php

namespace Czone\Surveys\Subscribers;

use Czone\Core\Api\Events\DayStartedEvent;
use Czone\Surveys\Models\SurveyAttempt;

class SurveySubscriber
{

    public function onDayStarted(DayStartedEvent $event){
        SurveyAttempt::where('survey_date', '<', $event->getDate())
            ->where('status', '=', SurveyAttempt::STATUS_ASSIGNED)
            ->update([
                'status' => SurveyAttempt::STATUS_EXPIRED
            ]);
    }

    /**
     * Register the listeners for the subscriber.
     *
     * @param  \Illuminate\Events\Dispatcher  $events
     */
    public function subscribe($events)
    {
        $events->listen(
            DayStartedEvent::class,
            static::class.'@onDayStarted'
        );
    }
}