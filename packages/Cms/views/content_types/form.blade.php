@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-heading"><h3>{{!isset($model)?'Add':'Edit'}} Content Type</h3></div>
        <div class="panel-body">
            {!! \BsForm::open(['method' => 'POST', 'url' => !isset($model)?'/admin/cms/content_types/save':'/admin/cms/content_types/update/'.$model->id, 'onsubmit' => 'javascript:submitForm(event)', 'model'=> isset($model)?$model:null]) !!}
            {!! \BsForm::text('title') !!}

            {!! \BsForm::submit('Submit') !!}

            {!! \BsForm::close() !!}
        </div>
    </div>
@endsection