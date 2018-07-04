@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-heading">
            <h1>Send Newsletter</h1>
        </div>
        <div class="panel-body">
            {!! BsForm::open(['route' => 'newsletters.send']) !!}
            {!! BsForm::text('sender_email', 'Sender Email') !!}
            {!! BsForm::text('sender_name', 'Sender Name') !!}
            {!! BsForm::text('subject', 'Subject') !!}
            {!! BsForm::editor('body', 'Body', null, ['id' => 'editor']) !!}
            {!!  BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>

@endsection