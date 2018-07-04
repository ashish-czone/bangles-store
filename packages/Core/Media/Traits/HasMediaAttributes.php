<?php

namespace Czone\Core\Media\Traits;

use Czone\Core\Media\Services\MediaService;
use Illuminate\Http\UploadedFile;

trait HasMediaAttributes
{
    /*protected $thumbnailConfigs = [
        'SMALL_IMAGE' => [
            'width' => 150,
            'height' => 150
        ]
    ];*/



    public static function bootHasMediaAttributes()
    {
        static::$traitMethods[] = 'constructHasMediaAttributes';
        $mediaService = \App::make(MediaService::class);
        static::creating(function($model) use($mediaService){
            foreach ($model->getMediaColumns() as $column => $type){
                if($model->$column instanceof UploadedFile || strpos($model->$column, 'data:') === 0){
                    $result = $mediaService->save($model->$column);
                    if(is_array($result)){
                        list($model->$column, $metadata) = $result;
                        $model->{$column."_metadata"} = $metadata;
                        $model->{$column."_size"} = $metadata['filesize'];
                    }
                    if(in_array($metadata['mimetype'], ['image/jpeg', 'image/jpg', 'image/png'])){
                        $model->{$column."_thumbnails"} = $mediaService->generateThumbnails($model->$column, $model->getThumbnailConfigs());
                    }

                }

            }
        });

        static::updating(function ($model) use($mediaService) {
            foreach ($model->getMediaColumns() as $column => $type){
                if($model->isDirty($column)){
                    $oldColumnValue = $model->getOriginal($column);
                    if($oldColumnValue){
                        $mediaService->delete($oldColumnValue);
                        if($model->getOriginal($column."_thumbnails")){
                            $mediaService->delete($model->getOriginal($column."_thumbnails"));
                        }
	                    $model->{$column."_thumbnails"} = null;
                    }

                    if($model->$column instanceof UploadedFile || strpos($model->$column, 'data:') === 0){
                        list($filePath, $metadata) = $mediaService->save($model->$column);
                        $model->$column = $filePath;
                        $model->{$column."_metadata"} = $metadata;
                        $model->{$column."_size"} = $metadata['filesize'];
	                    if(in_array($metadata['mimetype'], ['image/jpeg', 'image/jpg', 'image/png'])){
                            $model->{$column."_thumbnails"} = $mediaService->generateThumbnails($model->$column, $model->getThumbnailConfigs());
                        }
                    }

                }

            }
        });

        static::deleted(function (\Eloquent $model) use($mediaService) {
            foreach ($model->getMediaColumns() as $column => $type){
                $mediaService->delete($model->getOriginal($column));
                if($model->getOriginal($column."_thumbnails")){
                    $mediaService->delete($model->getOriginal($column."_thumbnails"));
                }
            }
        });
    }

    abstract public function getMediaColumns(): array;

    public function getThumbnailConfigs(){
        return $this->thumbnailConfigs;
    }

    public function constructHasMediaAttributes(){
        foreach ($this->getMediaColumns() as $column => $type){
            if(!isset($this->casts[$column.'_thumbnails'])){
                $this->casts[$column.'_thumbnails'] = 'array';
                $this->casts[$column.'_metadata'] = 'array';
                $this->guard(array_merge($this->getGuarded(), [$column.'_thumbnails', $column.'_metadata', $column.'_size']));
            }
        }
    }

    public function regenerateThumbnails(){
        $mediaService = \App::make(MediaService::class);
        foreach ($this->getMediaColumns() as $column => $type){
            $metadata = $this->{$column."_metadata"};
            if(in_array($metadata['mimetype'], ['image/jpeg', 'image/jpg', 'image/png'])){
                $mediaService->delete($this->{$column."_thumbnails"});
                $this->{$column."_thumbnails"} = $mediaService->generateThumbnails($this->$column, $this->getThumbnailConfigs());
            }
        }
        $this->save();
    }
}