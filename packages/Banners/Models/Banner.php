<?php

namespace Czone\Banners\Models;

use App\Models\Advertiser;
use Czone\Core\Api\Traits\HasCreatedBy;
use Czone\Core\Media\Traits\HasMediaAttributes;
use Czone\Core\Users\Models\User;

class Banner extends \Eloquent
{
    protected $table = 'banners';
    protected $primaryKey = 'banner_id';

    protected $fillable = ['status', 'image', 'link', 'created_at', 'updated_at', 'user_id'];

    //Fields-> title, 'status', image, description, link, created_at, updated_at, user_id
    use HasCreatedBy, HasMediaAttributes;

    const STATUS_ACTIVE = 'active';
    const STATUS_PENDING = 'pending';

    public function getStatusOptions(){
        return [
            static::STATUS_ACTIVE => 'Active',
            static::STATUS_PENDING => 'Pending',
        ];
    }

    protected $rules = [
        'status' => 'required',
        'image' =>  'required|dimensions:width=350,height=150'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getMediaColumns(): array
    {
        return ['image' => static::MEDIA_TYPE_IMAGE];
    }


}