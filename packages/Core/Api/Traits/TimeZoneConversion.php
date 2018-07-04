<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 23/11/17
 * Time: 1:19 PM
 */

namespace Czone\Core\Api\Traits;


use Carbon\Carbon;

trait TimeZoneConversion
{

    public function arrayToUTCTimezone($array, $keys = [])
    {
        foreach ($array as $key => $value){
            if(in_array($key, $keys)){
                $array[$key] = $this->toUTCTimezone($value);
            }
        }
    }

    public function toUTCTimezone($value):string
    {
        if(!$value instanceof Carbon){
            $value = new \DateTime($value, new \DateTimezone($this->getTimeZone()));
        }
        $value->setTimezone(new \DateTimezone('UTC'));
        return $value->format('Y-m-d H:i:s');
    }

    /**
     * @param $value
     * Refer http://carbon.nesbot.com/docs/#api-formatting for full list of formats
     * @param string $format- valid values toDayDateTimeString|diffForHumans|toDateTimeString|toDateString|toFormattedDateString
     * @return string
     */
    public function toUserTimezone($value, $format = 'M j, Y g:i A'):string
    {
        if($value === null){
            return '';
        }
        if(!$value instanceof Carbon){
            $value = Carbon::parse($value);
        }
        $timezone = $this->getTimeZone();
        return $value->tz($timezone)->format($format);
    }

    public function getTimeZone(){
        if(\Auth::user() && \Auth::user()->timezone){
            return \Auth::user()->timezone;
        }else{
            $timezone = 'Asia/Kolkata';
            return $timezone;
        }
    }

}