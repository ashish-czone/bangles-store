@extends('layouts.app')
@section('content')
<div class="panel panel-default">
    <div class="panel-body">
        <h1>{{!isset($model)?'Add':'Edit'}} DummyClassName</h1>
        {!! BsForm::open([
        'url' => (isset($model)?'/admin/DummyTableName/DummyTableName/update/'.$model->getKey():'/admin/DummyTableName/DummyTableName/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null
        ]) !!}
        {!! \BsForm::text('name') !!}
        {!! \BsForm::text('registration[email]') !!}
        <!--{!! \BsForm::text('mobile') !!}-->
        {!! \BsForm::select('status', 'Status', $statusOptions)  !!}
        {!! \BsForm::password('registration[password]') !!}
        {!! \BsForm::password('registration[password_confirmation]') !!}
        {!! BsForm::submit('Submit') !!}
        {!! BsForm::close() !!}
    </div>
</div>
@endsection