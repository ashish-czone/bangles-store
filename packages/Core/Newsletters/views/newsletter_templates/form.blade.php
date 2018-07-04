@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-heading">
            <h1>{{!isset($model)?'Add':'Edit'}} Newsletter Template</h1>
        </div>
        <div class="panel-body">
            {!! BsForm::open(['url' => isset($model)?'/admin/newsletters/newsletter_templates/update/'.$model->getKey():'/admin/newsletters/newsletter_templates/save',
            'model' => isset($model)?$model:\Request::old(),
            ]) !!}
            {!! BsForm::text('sender_email', 'Sender Email') !!}
            {!! BsForm::text('sender_name', 'Sender Name') !!}
            {!! BsForm::text('subject', 'Subject') !!}
            {!! BsForm::editor('body', 'Body', null, ['id' => 'editor']) !!}
            {!!  BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>

@endsection