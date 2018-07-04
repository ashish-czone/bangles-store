@extends('layouts.app')
@section('content')
    <h1>User Settings</h1>
<div class="panel panel-default">
    <div class="panel-body">
{!! BsForm::open([
    'url' => '/admin/users/user_settings/update',
    'method' => 'POST',
]) !!}

    {!! BsForm::select('settings[users.email_validation]', 'Email Validation',[0 => 'No', 1 => 'Yes'], config('users.email_validation')) !!}
    {!! BsForm::number('settings[users.threshold_for_notifying_not_logged_in_users]', 'Number of days after which login reminder is sent', config('users.threshold_for_notifying_not_logged_in_users')) !!}

{!! BsForm::submit() !!}
{!! BsForm::close() !!}
    </div>
    </div>
@endsection