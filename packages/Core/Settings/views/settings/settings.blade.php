@extends('layouts.app')
@section('content')<h1>Manage Settings</h1>
<div class="panel panel-default">
    <div class="panel-body">
        {!! BsForm::open([
            'route' => 'settings.config.update',
            'method' => 'POST',
        ]) !!}
        <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

            <div class="panel panel-default">
                <div class="panel-heading" role="tab" id="headingOne">
                    <h4 class="panel-title">
                        <a role="button" class="dis-block" data-toggle="collapse" data-parent="#accordion" href="#collapse_app" aria-expanded="true" aria-controls="collapse_app">
                            App Settings
                        </a>
                    </h4>
                </div>
                <div id="collapse_app" class="panel-collapse collapse show" role="tabpanel" aria-labelledby="headingOne">
                    <div class="panel-body">
                        @include('settings::elements.app_settings')
                    </div>
                </div>
            </div>

            <div class="panel panel-default">
                <div class="panel-heading" role="tab" id="headingOne">
                    <h4 class="panel-title">
                        <a role="button" class="dis-block" data-toggle="collapse" data-parent="#accordion" href="#collapse_mail" aria-expanded="false" aria-controls="collapse_mail">
                           Mail Settings
                        </a>
                    </h4>
                </div>
                <div id="collapse_mail" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingOne">
                    <div class="panel-body">
                        @include('settings::elements.mail_settings')
                    </div>
                </div>
            </div>
        </div>
        {!! BsForm::submit() !!}
        {!! BsForm::close() !!}
@endsection