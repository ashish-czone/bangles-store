<?php

namespace Czone\Core\Addresses;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\ServiceProvider;

class AddressesServiceProvider extends ServiceProvider
{

    public function boot(){
        Blueprint::macro('addresses', function ($prefix = ''){
            if($prefix){$prefix = $prefix.'_';}
            $this->string($prefix.'address1', 1000);
            $this->string($prefix.'address2', 1000)->nullable();
            $this->string($prefix.'city', 1000);
            $this->string($prefix.'state', 1000);
            $this->string($prefix.'country_code', 3);
            $this->string($prefix.'zip', 255)->nullable();
        });

        Blueprint::macro('nullableAddresses', function ($prefix = ''){
            if($prefix){$prefix = $prefix.'_';}
            $this->string($prefix.'address1', 1000)->nullable();
            $this->string($prefix.'address2', 1000)->nullable();
            $this->string($prefix.'city', 1000)->nullable();
            $this->string($prefix.'state', 1000)->nullable();
            $this->string($prefix.'country_code', 3)->nullable();
            $this->string($prefix.'zip', 255)->nullable();
        });

        Blueprint::macro('dropAddresses', function ($prefix = ''){
            if($prefix){$prefix = $prefix.'_';}
            $this->dropColumn($prefix.'address1');
            $this->dropColumn($prefix.'address2');
            $this->dropColumn($prefix.'city');
            $this->dropColumn($prefix.'state');
            $this->dropColumn($prefix.'country_code');
            $this->dropColumn($prefix.'zip');
        });

        $this->loadMigrationsFrom(__DIR__.'/migrations');
    }

}