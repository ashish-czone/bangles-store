@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            @foreach($themes->all() as $theme)
                @if($theme->settings['area'] == 'frontend')
                    <div>
                        <span>{{$theme->name}}</span><a class="btn btn-default" target="_blank" href="{{url('?___theme='.$theme->name)}}">Preview</a>
                    @if(config('themes.customer_theme') !== $theme->name)
                    <a class="btn btn-success" href="{{url('/admin/themes/themes/activate/'.$theme->name)}}">Activate</a>
                    </div>
                    @endif
                @endif
            @endforeach
        </div>
    </div>

@endsection