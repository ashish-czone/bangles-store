<?php

namespace Czone\Core\Addresses\Providers;

use Czone\Core\Addresses\Traits\AddressProvider;

class Google
{

    use AddressProvider;

    public function geocodeAddress($address): array
    {
        return $address;
    }
}