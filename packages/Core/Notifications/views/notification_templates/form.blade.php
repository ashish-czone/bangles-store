@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h3>Edit Notification</h3>

                {!! BsForm::open(['url' => '/admin/notifications/notification_templates/update/'.$model->id,
                'model' => $model,
                'method'=> 'POST'

                ]) !!}

                @if(isset($model))
                    Channel: {{$model->channel}}
                @else
                {!! BsForm::select('channel', 'Channel', ['mail'    =>  'Mail', 'sms'   =>  'SMS', 'database'   =>  'Database']) !!}
                @endif

                {!! BsForm::text('subject') !!}
                {!! BsForm::editor('body', 'Body', null, ['id' => 'body_text']) !!}

                {!! BsForm::textarea('cc') !!}
                {!! BsForm::textarea('bcc') !!}
                {!! BsForm::text('sender_name') !!}
                {!! BsForm::text('sender_email') !!}

                {!! BsForm::submit('Submit') !!}
                {!! BsForm::close() !!}
        </div>
    </div>
@endsection