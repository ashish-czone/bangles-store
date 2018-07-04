<?php

namespace Czone\Core\Loggable\Traits;

use Czone\Core\Loggable\Models\AttributeLog;
use Czone\Core\Loggable\Observers\LoggableObserver;
use Illuminate\Database\Eloquent\Relations\MorphMany;


trait Loggable
{

    /**
     * Register events that intercept when model is being saved.
     */
    public static function bootLoggable()
    {
        static::observe(app(LoggableObserver::class));
    }

    /**
     * Get a list of attributes that are loggable.
     *
     * @return array
     */
    public function getLoggableAttributes(): array
    {
        return [];
    }

    /**
     * Get a list of attributes that are unloggable.
     *
     * @return array
     */
    public function getUnloggableAttributes(): array
    {
        return [];
    }

    /**
     * Relation to changes.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function logs(): MorphMany
    {
        return $this->morphMany(AttributeLog::class, 'loggable')
            ->orderBy('created_at', 'desc');
    }


}