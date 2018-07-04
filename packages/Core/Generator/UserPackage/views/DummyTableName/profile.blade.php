@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-5 center-block-1">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h1>{{!isset($model)?'Add':'Edit'}} User</h1>
                {!! BsForm::open([
                'url' => (isset($model)?'/admin/users/users/update/'.$model->getKey():'/admin/users/users/save'),
                'method' => 'POST',
                'model' => isset($model)?$model:null
                ]) !!}
                {!! \BsForm::text('name') !!}
                {!! \BsForm::text('registration[email]') !!}

                <!--{!! \BsForm::text('mobile') !!}-->
                    {{--{!! \BsForm::select('status', 'Status', $statusOptions)  !!}--}}
                    {!! \BsForm::password('registration[current_password]') !!}
                    {!! \BsForm::password('registration[password]') !!}
                    {!! \BsForm::password('registration[password_confirmation]') !!}
                    {!! BsForm::submit('Submit') !!}
                    {!! BsForm::close() !!}
                </div>
            </div>
        </div>
    </div>

@endsection