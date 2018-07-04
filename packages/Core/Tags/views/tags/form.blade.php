@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h3>{{isset($model)?'Edit':'Add'}} Tag</h3>

                {!! BsForm::open(['url' => isset($model)?'/admin/tags/tags/update/'.$model->id:'/admin/tags/tags/save',
                'model' => isset($model)?$model:null,
                'method'=> 'POST'

                ]) !!}

            {!! BsForm::text('title') !!}
            {{--{!! BsForm::text('slug') !!}--}}
            {{--{!! BsForm::text('type') !!}--}}

                {!! BsForm::submit('Submit') !!}
                {!! BsForm::close() !!}
        </div>
    </div>
@endsection