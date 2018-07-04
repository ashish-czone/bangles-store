@extends('layouts.app')
@section('content')
    @php
        $content = \Czone\Cms\Models\ContentType::findOrFail(Request::input('filters.type'));
    @endphp
    <div class="panel panel-default">
        <div class="panel-heading"><h3>{{!isset($model)?'Add':'Edit'}} {{$content->title}}</h3></div>
        <div class="panel-body">
            {!! \BsForm::open(['method' => 'POST', 'url' => !isset($model)?'/admin/cms/contents/save':'/admin/cms/contents/update/'.$model->id, 'onsubmit' => 'javascript:submitForm(event)', 'model'=> isset($model)?$model:null]) !!}

            {!! \BsForm::text('title') !!}
            {{--{!! BsForm::select('type', 'Type', \Czone\Cms\Models\ContentType::pluck('title', 'id')) !!}--}}
            {!! BsForm::hidden('type', $content->id) !!}
            {!! \BsForm::text('sub_title') !!}
            {!! BsForm::fileupload('image', 'Image', isset($model) ? $model->image : NULL,
       [
           'id' => 'content-image',
           'multiple' => false,

        ],
        route('media.upload', [
               'guard' => config('auth.defaults.guard'),
               'uploadable_type' => 'contents',
               'uploadable_id' => isset($model) ? $model->id : NULL
               ]),
           url('admin/media/media/delete')

           ) !!}
            {!! \BsForm::editor('description', NULL, NULL, ['id' => 'content-type-description']) !!}
            {!! BsForm::select('status', 'Status',  \Czone\Cms\Models\Content::getStatusOptions()) !!}
            {!! BsForm::text('link') !!}
            <hr/>

            {!! \BsForm::submit('Submit') !!}

            {!! \BsForm::close() !!}
        </div>
    </div>
@endsection