@extends('layouts.app')
@section('content')
<div class="panel panel-default">
    <div class="panel-body">
        <h1>{{!isset($model)?'Add':'Edit'}} Ticket</h1>
        {!! BsForm::open([
        'url' => (isset($model)?'/admin/tasks/tasks/update/'.$model->getKey():'/admin/tasks/tasks/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null
        ]) !!}
        {!! \BsForm::text('reason') !!}
        {!! BsForm::editor('description', 'Description', NULL, ['id'    =>  'ticket-description']) !!}
        {!! BsForm::submit('Submit') !!}
        {!! BsForm::close() !!}
    </div>
</div>
@endsection