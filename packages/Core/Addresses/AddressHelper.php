<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 13/04/18
 * Time: 2:30 PM
 */

namespace Czone\Core\Addresses;


class AddressHelper
{

    public static function getFormattedAddress($address, $prefix = ''){
        if($prefix){$prefix = $prefix.'_';}
        return ($address[$prefix.'contact']?'Contact No. '.$address[$prefix.'contact']:'')
               .($address[$prefix.'address1']?', '.$address[$prefix.'address1']:'')
            .($address[$prefix.'address2']?', '.$address[$prefix.'address2']:'')
            .($address[$prefix.'city']?', '.$address[$prefix.'city']:'')
            .($address[$prefix.'state']?', '.$address[$prefix.'state']:'')
            . ($address[$prefix.'zip']?', '.$address[$prefix.'zip']:'')
            .($address[$prefix.'country_code']?', '.$address[$prefix.'country_code']:'')
            ;
    }

    public static function getRules($prefix = ''){
        if($prefix){$prefix = $prefix.'_';}
        return [
            $prefix.'address1' => 'required',
            $prefix.'city' => 'required',
            $prefix.'state' => 'required',
            $prefix.'country_code' => 'required'
        ];
    }

    public static function getColumns($prefix = ''){
        if($prefix){$prefix = $prefix.'_';}
        return [
            $prefix.'address1',
            $prefix.'address2',
            $prefix.'city',
            $prefix.'state',
            $prefix.'zip',
            $prefix.'country_code',
	        $prefix.'contact'
        ];
    }
}