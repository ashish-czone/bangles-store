<?php
/**
 * Created by PhpStorm.
 * User: ashish
 * Date: 10/10/17
 * Time: 3:58 PM
 */

namespace Czone\Core\Media\Traits;


use Czone\Core\Media\Models\Media;
use Czone\Core\Media\Services\MediaService;

trait HasMedia
{

    public static function bootHasMedia(){
        static::deleted(function (\Eloquent $model){
            $model->media->each->delete();
        });
    }

    public function media(){
        /**
         * @var $this \Eloquent
         */
        return $this->morphMany(Media::class, 'uploadable');
    }

    public function medium(){
        /**
         * @var $this \Eloquent
         */
        return $this->morphOne(Media::class, 'uploadable');
    }

    public function images(){
        /**
         * @var $this \Eloquent
         */
        return $this->media()
            ->where('type', static::MEDIA_TYPE_IMAGE)
            ;
    }

	public function image(){
		/**
		 * @var $this \Eloquent
		 */
		return $this->medium()
		            ->where('type', static::MEDIA_TYPE_IMAGE)
			;
	}

    public function videos(){
        /**
         * @var $this \Eloquent
         */
        return $this->media()
            ->where('type', static::MEDIA_TYPE_VIDEO)
            ;
    }

    public function audios()
    {
	    /**
	     * @var $this \Eloquent
	     */
	    return $this->media()
	                ->where('type', static::MEDIA_TYPE_AUDIO)
		    ;
    }

    public function documents(){
        /**
         * @var $this \Eloquent
         */
        return $this->media()
            ->where('type', static::MEDIA_TYPE_IMAGE)
            ;
    }
}