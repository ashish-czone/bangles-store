<?php

namespace Czone\Core\Media\Models;

use Czone\Core\Api\Traits\HasCreatedBy;
use Czone\Core\Media\Traits\HasMediaAttributes;
use Czone\Core\Users\Models\User;

class Media extends \Eloquent
{
    use HasMediaAttributes;

    protected $table = 'media';
    public $timestamps = true;


    protected $attributes = [
        'type' => self::MEDIA_TYPE_IMAGE
    ];

    protected $thumbnailConfigs = [
        'SMALL' => [
                'width' => 100,
                'height' => 100
            ],
            'MEDIUM' => [
                'width' => 250,
                'height' => 250
            ],
            'LARGE' => [
                'width' => 500,
                'height' => 500
            ]
    ];

    protected $fillable = ['uploadable_id', 'uploadable_type', 'user_id', 'file', 'file_metadata', 'file_thumbnails', 'file_size', 'type', 'alt'];


    public function uploadable()
    {
        return $this->morphTo();
    }

    public function getMediaColumns(): array
    {
        return ['file' => static::MEDIA_TYPE_IMAGE];
    }

    public function getThumbnailConfigs(){
        $uploadableType = $this->uploadable_type;
        return config("$uploadableType.thumbnails", $this->thumbnailConfigs);
    }


}