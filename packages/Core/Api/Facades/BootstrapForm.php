<?php 

namespace Czone\Core\Api\Facades;

use Illuminate\Support\Facades\Facade;

class BootstrapForm extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'extended_bootstrap_form';
    }
}
