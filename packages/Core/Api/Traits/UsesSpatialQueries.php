<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 01/11/17
 * Time: 7:25 PM
 */

namespace Czone\Core\Api\Traits;


use Illuminate\Database\Eloquent\Builder;

trait UsesSpatialQueries
{


    /**
     * @param Builder $builder
     * @param string $route Ex. database_column_name|LINESTRING(long_val lat_val, long_val lat_val, ...)
     * @param string|array $point Ex. database_column_name|POINT(long_val lat_val)|[long_val lat_val]|[long_column_name lat_column_name]
     * @param int $radius Ex. 10
     * @return Builder
     * @throws \Exception
     */
    public function scopeWithin(Builder $builder, string $route, $point, int $radius){
        if(is_string($route) && strpos($route, 'LINESTRING') === 0){
            $route = "ST_GeomFromText('$route')";
        }
        if(is_array($point)){
            $point = "POINT($point[0], $point[1])";
        }
        $units = $this->getDistanceUnits();
        if($units == static::DISTANCE_UNIT_MILES){
            $multiplier = 1609.34;
        }elseif ($units == static::DISTANCE_UNIT_KM){
            $multiplier = 1000;
        }else{
            throw new \InvalidArgumentException("$units must be either miles or km");
        }
        $driver = config('database.default');
        if($driver == 'mysql'){
            $radius = ($radius*$multiplier)/111195;
            return $builder->where(\DB::raw("ST_Within($point, ST_Buffer($route, $radius))"), '=', 1);

        }elseif($driver == 'pgsql'){


        }else{
            throw new \Exception('Database '.$driver.' is not supported by spatial queries trait');
        }

    }

    /**
     * @param Builder $builder
     * @param $route1Origin
     * @param $route1Destination
     * @param $route2Origin
     * @param $route2Destination
     * @param string $direction
     * @return Builder
     */
    public function scopeAlongDirection(Builder $builder, $route1Origin, $route1Destination, $route2Origin, $route2Destination, $direction = 'same'){
        $route1Origin = $this->normalizePoint($route1Origin);
        $route1Destination = $this->normalizePoint($route1Destination);
        $route2Origin = $this->normalizePoint($route2Origin);
        $route2Destination = $this->normalizePoint($route2Destination);
        if($direction == 'same'){
            return $builder->where(function($query) use($route1Origin, $route1Destination, $route2Origin, $route2Destination){
                $query->where(\DB::raw("ST_DISTANCE($route1Origin, $route2Origin)"), '<', \DB::raw("ST_DISTANCE($route1Origin, $route2Destination)"))
                    ->where(\DB::raw("ST_DISTANCE($route1Destination, $route2Destination)"), '<', \DB::raw("ST_DISTANCE($route1Destination, $route2Origin)"))
                ;
            });
        }else{
            return $builder->where(function($query) use($route1Origin, $route1Destination, $route2Origin, $route2Destination){
                $query->where(\DB::raw("ST_DISTANCE($route1Origin, $route2Origin)"), '>', \DB::raw("ST_DISTANCE($route1Origin, $route2Destination)"))
                    ->orWhere(\DB::raw("ST_DISTANCE($route1Destination, $route2Destination)"), '>', \DB::raw("ST_DISTANCE($route1Destination, $route2Origin)"))
                ;
            });
        }

    }

    public function scopeAgainstDirection(Builder $builder, $route1Origin, $route1Destination, $route2Origin, $route2Destination){
        return $this->scopeAlongDirection($builder, $route1Origin, $route1Destination, $route2Origin, $route2Destination, 'opposite');
    }

    /**
     * @param Builder $builder
     * @param $referencePoint -> Center of the circle
     * @param $point -> point that needs to be checked
     * @param int $radius
     * @return Builder
     */
    public function scopeWithinPoint(Builder $builder, array $referencePoint, array $point, int $radius){
        return $builder->where(\DB::raw($this->getDistanceQueryFragment($referencePoint, $point)), '<', $radius);
    }

    private function normalizePoint($point){
        if(is_array($point)){
            if(isset($point['longitude'])){
                return "POINT({$point['longitude']}, {$point['latitude']})";
            }else{
                return "POINT($point[0], $point[1])";
            }

        }else{
            return $point;
        }
    }

    public function scopeSelectDistance(Builder $builder, array $referencePoint, array $point, string $alias = 'distance', $rounding_places = 0){
        $query = $this->getDistanceQueryFragment($referencePoint, $point);
        return $builder->addSelect(\DB::raw("ROUND($query, $rounding_places) AS $alias"));

    }

    private function getDistanceQueryFragment(array $referencePoint, array $point){
        $units = $this->getDistanceUnits();
        if($units == static::DISTANCE_UNIT_MILES){
            $multiplier = 3959;
        }elseif ($units == static::DISTANCE_UNIT_KM){
            $multiplier = 6371;
        }else{
            throw new \InvalidArgumentException("$units must be either miles or km");
        }

        if(isset($referencePoint['longitude']) && isset($referencePoint['latitude'])){
            $referencePoint = [$referencePoint['longitude'], $referencePoint['latitude']];
        }
        if(isset($point['longitude']) && isset($point['latitude'])){
            $point = [$point['longitude'], $point['latitude']];
        }

        return "( $multiplier * ACOS( 
                COS( RADIANS( $point[1] ) ) * 
                COS( RADIANS( $referencePoint[1] ) ) * 
                COS( RADIANS( $referencePoint[0] ) - 
                RADIANS( $point[0] ) ) + 
                SIN( RADIANS( $point[1] ) ) * 
                SIN( RADIANS( $referencePoint[1]) ) 
            )  )";
    }

    abstract public function getDistanceUnits();
}
