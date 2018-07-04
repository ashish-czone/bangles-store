<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 02/11/17
 * Time: 2:07 PM
 */

namespace Czone\Core\Api\Traits;




trait HasRouteAttribute
{
    use UsesMaps;

    public static function bootHasRouteAttribute(){
        static::creating(function (HasRouteAttribute $model){
            foreach ($model->getRouteColumns() as $column => $latLonColumns){
                $model->setRouteColumnValue($column, $latLonColumns);
            }
        });

        static::updating(function (HasRouteAttribute $model){
            foreach ($model->getRouteColumns() as $column => $latLonColumns){
                if($model->isDirty($latLonColumns)){
                    $model->setRouteColumnValue($column, $latLonColumns);
                }
            }

        });
    }

    public function setRouteColumnValue($column, $latLonColumns){
        $origin = (object)[
            'latitude' => $this->{$latLonColumns[0]},
            'longitude' => $this->{$latLonColumns[1]}
        ];
        $destination = (object)[
            'latitude' => $this->{$latLonColumns[3]},
            'longitude' => $this->{$latLonColumns[4]}
        ];
        if($this->getMapAdapter() == 'google'){
            $linestring = $this->getRouteViaGoogle($origin, $destination);
        }elseif($this->getMapAdapter() == 'here'){
            $linestring = $this->getRouteViaHere($origin, $destination);
        }else{
            throw new \Exception('Adapter \''.$this->getMapAdapter().'\' is not supported');
        }

        $this->$column = \DB::raw("ST_GeographyFromText('$linestring')");
    }



    /**
     * @return array
     * Ex. ['route' => ['origin_latitude', 'origin_longitude', 'destination_latitude', 'destination_longitude']
     */
    abstract public function getRouteColumns():array ;

    abstract public function getMapAdapter();

}