<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 17/10/17
 * Time: 11:02 AM
 */

namespace Czone\Core\Api\Traits;


use Carbon\Carbon;
use Czone\Core\Api\Events\ScheduledEvent;
use Illuminate\Support\Collection;

trait HasScheduledEvents
{

    private $scheduledEvent;

    public static function bootHasScheduledEvents(){
        static::$traitMethods[] = 'constructHasScheduledEvents';
    }

    public function constructHasScheduledEvents(){
        $this->addObservableEvents(array_keys($this->getScheduledEventsFieldMap()));
    }

    /**
     * @var array
     * Ex.
     *  [
     *  'expired' => [
     *      'field' => 'expiry_date',
     *      'intervals' => [-10, -5, 0, 10],
     *      'callable' => 'getExpiredOn'
     * ]
     * ]
     */
    abstract public function getScheduledEventsFieldMap():array ;

    public function getModelsWithScheduledEventOn($column, Carbon $date): Collection{
        return static::where(\DB::raw('DATE('.static::getTable().'.'.$column.')'), '=', $date->toDateString())
            ->get();
    }

    public function getScheduledEvent():ScheduledEvent{
        return $this->scheduledEvent;
    }

    public function setScheduledEvent(ScheduledEvent $event){
        $this->scheduledEvent = $event;
    }

    public function fireScheduledEvents(Carbon $carbon = null){
        if(!$carbon){$carbon = Carbon::now();}
        foreach ($this->getScheduledEventsFieldMap() as $event => $map){
            if(!isset($map['intervals'])){$map['intervals'] = [0];}
            foreach ($map['intervals'] as $interval) {

                if (isset($map['callable'])) {
                    $models = $this->{$map['callable']}($carbon->addDays($interval), $interval, $event);
                } else {
                    $models = $this->getModelsWithScheduledEventOn($map['field'], $carbon->addDays($interval));
                }
                if($models instanceof Collection){
                    $scheduledEvent = new ScheduledEvent($carbon, $interval);
                    foreach ($models as $model) {
                        $model->setScheduledEvent($scheduledEvent);
                        $model->fireEvent($event);
                    }
                }

            }
        }

    }
}