@extends('layouts.app')
@section('content')
    <h1>Manage Settings</h1>
    <div class="panel panel-default">
        <div class="panel-body">
            {!! BsForm::open([
                'route' => 'settings.config.update',
                'method' => 'POST',
            ]) !!}
            <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">


                @php $index=0 @endphp
                @foreach(\Czone\Core\Settings\Settings::getSegments() as $key => $segment)
                    @php
                        $view = view($segment['view'])->render();

                        if(!trim($view)){
                            continue;
                        }
                    @endphp
                    <div class="panel panel-default">
                        <div class="panel-heading" role="tab" id="headingOne">
                            <h4 class="panel-title">
                                <a role="button" class="dis-block" data-toggle="collapse" data-parent="#accordion" href="#collapse_{{$key}}" aria-expanded="{{$index?'false':'true'}}" aria-controls="collapse_{{$key}}">
                                    {{$segment['title']}}
                                </a>
                            </h4>
                        </div>
                        <div id="collapse_{{$key}}" class="panel-collapse collapse {{$index?'':'in'}}" role="tabpanel" aria-labelledby="headingOne">
                            <div class="panel-body">
                                {!! $view !!}
                            </div>
                        </div>
                    </div>
                    @php $index++ @endphp
                    @endforeach

            </div>
            {!! BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>
@endsection