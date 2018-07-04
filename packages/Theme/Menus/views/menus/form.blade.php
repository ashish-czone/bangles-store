@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h3>{{isset($model)?'Edit':'Add'}} Menu</h3>

                {!! BsForm::open(['url' => isset($model)?'/admin/menus/menus/update/'.$model->id:'/admin/menus/menus/save',
                'model' => isset($model)?$model:null,
                'method'=> 'POST'

                ]) !!}

                {!! BsForm::text('title') !!}

                {!! BsForm::submit('Submit') !!}
                {!! BsForm::close() !!}
        </div>
    </div>
@endsection