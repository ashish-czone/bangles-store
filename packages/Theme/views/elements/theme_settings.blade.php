@can('accessRule', [\Czone\Core\Users\Models\User::class, \Czone\Theme\ThemeConstants::PERM_THEME_CONFIGURE])
    @php
    $mediaId = config('theme.logo');
    if($mediaId){
        $media = \Czone\Core\Media\Models\Media::find($mediaId);
    }
    $faviconId = config('theme.favicon');
    if($faviconId){
        $favicon = \Czone\Core\Media\Models\Media::find($faviconId);
    }
    @endphp
    {!! BsForm::fileupload('settings[theme.favicon]', 'Favicon', isset($favicon)? $favicon: null, ['id' => 'theme-favicon-image'], route('media.upload', ['guard' => config('auth.defaults.guard')]), url(config('auth.defaults.guard').'/media/media/delete'), ['media_type' => \Czone\Core\Api\BaseModel::MEDIA_TYPE_IMAGE]) !!}

    {!! BsForm::fileupload('settings[theme.logo]', 'Logo', isset($media)? $media: null, ['id' => 'theme-logo-image'], route('media.upload', ['guard' => config('auth.defaults.guard')]), url(config('auth.defaults.guard').'/media/media/delete'), ['media_type' => \Czone\Core\Api\BaseModel::MEDIA_TYPE_IMAGE]) !!}


    <h3>Social Links</h3>

    {!! BsForm::text('settings[facebook]', 'Facebook', config('facebook')) !!}
    {!! BsForm::text('settings[pinterest]', 'Pinterest', config('pinterest')) !!}
    {!! BsForm::text('settings[instagram]', 'Instagram', config('instagram')) !!}
    {!! BsForm::text('settings[linkedin]', 'LinkedIn', config('linkedin')) !!}

    <h3>Third Party Services</h3>

    {!! BsForm::text('settings[google.map_api_key]', 'Google Map Key', config('google.map_api_key')) !!}

@endcan