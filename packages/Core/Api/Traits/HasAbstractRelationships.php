<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 18/10/17
 * Time: 11:16 AM
 */

namespace Czone\Core\Api\Traits;


trait HasAbstractRelationships
{

    /**
     * Modifies HasRelationships::newRelatedInstance
     * Uses IOC to create relation instance instead of 'new'
     *
     * @param  string  $class
     * @return mixed
     */
    protected function newRelatedInstance($class)
    {
        return tap(app($class), function ($instance) {
            if (! $instance->getConnectionName()) {
                $instance->setConnection($this->connection);
            }
        });
    }

}