@extends('layouts.app')
@section('content')
    <h1>App Settings</h1>
    <div class="panel panel-default">
        <div class="panel-body">
    {!! BsForm::open([
        'url' => '/admin/settings/app_settings/update',
        'method' => 'POST',
    ]) !!}
            {!! BsForm::text('settings[app.name]', 'App Name', config('app.name')) !!}
            {!! BsForm::text('settings[app.url]', 'App Url', config('app.url')) !!}
            {!! BsForm::text('settings[app.date_format]', 'Date Format', config('app.date_format', 'Y-m-d H:i:s')) !!}
            {!! BsForm::text('settings[session.lifetime]', 'Session LifeTime', config('session.lifetime'), ['suffix' => BsForm::addonText('Min')]) !!}
            {!! BsForm::select('settings[app.timezone]', 'Application timezone (This is used for cron jobs)', array_combine(DateTimeZone::listIdentifiers(), DateTimeZone::listIdentifiers()), config('app.timezone')) !!}
            {!! BsForm::radios('settings[app.debug]', 'Application in debug Mode?', [1 => 'Yes', 0 => 'No'], (int)config('app.debug'), true) !!}
            {!! BsForm::submit() !!}
{!! BsForm::close() !!}
        </div>
        </div>
    @endsection