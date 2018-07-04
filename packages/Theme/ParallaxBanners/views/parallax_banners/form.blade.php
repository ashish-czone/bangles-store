@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h3>{{isset($model)?'Edit':'Add'}} Parallax Banner</h3>

                {!! BsForm::open(['url' => isset($model)?'/admin/parallax_banners/parallax_banners/update/'.$model->id:'/admin/parallax_banners/parallax_banners/save',
                'model' => isset($model)?$model:null,
                'method'=> 'POST'

                ]) !!}

            {!! BsForm::fileupload('image', 'Background Image', isset($model)?$model->image:NULL, ['id' => 'parallax-image'], route('media.upload', [
                                            'guard' => config('auth.defaults.guard'),
                                            'uploadable_type' => app(\Czone\Theme\ParallaxBanners\Models\ParallaxBanner::class)->getTable(),
                                            'uploadable_id' => isset($model)?$model->id:NULL
                                            ]),
                                    url(config('auth.defaults.guard').'/media/media/delete'), ['media_type' => \Czone\Core\Api\BaseModel::MEDIA_TYPE_IMAGE])
            !!}

                {!! BsForm::editor('text', 'Text', NULL, ['id' => 'parallax-text']) !!}

                {!! BsForm::submit('Submit') !!}
                {!! BsForm::close() !!}
        </div>
    </div>
@endsection