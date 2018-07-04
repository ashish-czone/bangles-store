@extends('layouts.app')
@section('content')
<div class="panel panel-default">
    <div class="panel-body">
        <h1>{{!isset($model)?'Add':'Edit'}} User</h1>
        {!! BsForm::open([
        'url' => (isset($model)?'/admin/users/users/update/'.$model->getKey():'/admin/users/users/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null
        ]) !!}

        {!! \BsForm::text('name') !!}
        {!! \BsForm::text('registration[email]', 'Email') !!}
        @if(isset($model))
            {!! BsForm::hidden('registration['.$model->registration->getKeyName().']', $model->registration->id) !!}
    @endif
        <!--{!! \BsForm::text('mobile') !!}-->
        {!! \BsForm::select('status', 'Status', $statusOptions)  !!}
        @if(isset($model) && \Auth::id()==$model->id && Auth::user()->registration->userable_type==$model->getTable())
            {!! \BsForm::password('registration[current_password]', 'Current Password') !!}
        @endif
        {!! \BsForm::password('registration[password]', 'Password') !!}
        {!! \BsForm::password('registration[password_confirmation]', 'Confirm Password') !!}
        {!! BsForm::submit('Submit') !!}
        {!! BsForm::close() !!}
    </div>
</div>
@endsection