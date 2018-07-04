<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 25/06/18
 * Time: 7:32 PM
 */

namespace Czone\Sales\Traits;


trait PaymentGateway
{

    public function getConfig(){
        $config = array_keys(config($this->getname().'_gateway'));
        $fields = [];
        foreach ($config as $key => $value){
            $fields[] = $this->getname().'_gateway.'.$key;
        }
        return $fields;
    }
}