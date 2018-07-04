@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h3>{{isset($model)?'Edit':'Add'}} Banner</h3>

                {!! BsForm::open(['url' => isset($model)?'/admin/banners/theme_banners/update/'.$model->id:'/admin/banners/theme_banners/save',
                'model' => isset($model)?$model:null,
                'method'=> 'POST',
                'files' =>  true

                ]) !!}

                {!! BsForm::fileupload('image', 'Image', isset($model)?$model->image:NULL, ['id' => 'banner-image'], route('media.upload', [
                                            'guard' => config('auth.defaults.guard'),
                                            'uploadable_type' => app(\Czone\Theme\Banners\Models\ThemeBanner::class)->getTable(),
                                            'uploadable_id' => isset($model)?$model->id:NULL
                                            ]),
                                    url(config('auth.defaults.guard').'/media/media/delete'), ['media_type' => \Czone\Core\Api\BaseModel::MEDIA_TYPE_IMAGE]) !!}

                {!! BsForm::editor('top_text') !!}
                {!! BsForm::editor('center_text') !!}
                {!! BsForm::text('link_text') !!}
                {!! BsForm::text('link') !!}
                {!! BsForm::select('status', 'Status',  $statusOptions) !!}
                {!! BsForm::submit('Submit') !!}
                {!! BsForm::close() !!}
        </div>
    </div>
@endsection