<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 05/10/17
 * Time: 7:04 PM
 */

namespace Czone\Core\Addresses\Traits;


use Czone\Core\Addresses\Providers\Google;

trait HasGeoAddresses
{

    protected $addressColumns = [];



    protected $addressAttributes = [
        'latitude', 'longitude', 'address1', 'address2', 'city', 'state', 'zip', 'country'
    ];


    protected $provider = Google::class;

    public static function bootHasGeoAddresses(){
        static::saving(function (HasGeoAddresses $model){
            foreach ($model->addressColumns as $addressColumn){
                $model->$addressColumn = $model->getProvider()->geocodeAddress($model->$addressColumn);
                $model->setAddressAttributes($addressColumn);
            }
        });
    }

    public function getProvider():AddressProvider{
        return new $this->provider();
    }

    protected function setAddressAttributes($addressColumnName){
        $addressValue = $this->$addressColumnName;
        foreach ($this->addressAttributes as $addressAttribute){
            $this->{$addressColumnName."_".$addressAttribute} = $addressValue[$addressAttribute];
        }
    }
}