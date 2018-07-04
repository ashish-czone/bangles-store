@extends('layouts.app')
@section('content')
<div class="panel panel-default">
    <div class="panel-body">
        <h1>{{!isset($model)?'Add':'Edit'}} Customer</h1>
        {!! BsForm::open([
        'url' => (isset($model)?'/admin/customers/customers/update/'.$model->getKey():'/admin/customers/customers/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null
        ]) !!}
        {!! \BsForm::text('name') !!}
        {!! \BsForm::text('registration[email]', 'Email') !!}
        <!--{!! \BsForm::text('mobile') !!}-->
        {!! \BsForm::select('status', 'Status', $statusOptions)  !!}
        {!! \BsForm::password('registration[password]', 'Password') !!}
        {!! \BsForm::password('registration[password_confirmation]' , 'Confirm Password') !!}
        {!! BsForm::submit('Submit') !!}
        {!! BsForm::close() !!}
    </div>
</div>
@endsection