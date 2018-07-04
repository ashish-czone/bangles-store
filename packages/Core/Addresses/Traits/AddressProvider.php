<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 10/10/17
 * Time: 5:29 PM
 */

namespace Czone\Core\Addresses\Traits;


trait AddressProvider
{

    abstract public function geocodeAddress($address):array ;
}