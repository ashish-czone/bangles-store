@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h3>{{isset($model)?'Edit':'Add'}} a widget</h3>
            @if(Request::input('widget') || isset($model))
                {!! BsForm::open(['url' => isset($model)?'/admin/widgets/widgets/update/'.$model->id:'/admin/widgets/widgets/save',
                'model' => isset($model)?$model:null,
                'method'=> 'POST'

                ]) !!}
                Widget: {{isset($model)?$model->widget:Request::input('widget')}}
                {!! BsForm::text('title', 'Title') !!}
                {!! BsForm::select('published', 'Published', ['No', 'Yes']) !!}
                {!! BsForm::hidden('widget', isset($model)?$model->widget:Request::input('widget')) !!}
                {!! BsForm::select('theme_position', 'Theme position', array_combine(\App::make('igaster.themes')->find(config('themes.customer_theme'))->settings['positions'], \App::make('igaster.themes')->find(config('themes.customer_theme'))->settings['positions']), null, ['placeholder' => 'Position']) !!}

                {!! implode('', \Czone\Theme\Widgets\WidgetsRegistry::getWidget(isset($model)?$model->widget:Request::input('widget'))->settingsForm(isset($model), isset($model)?$model->options:[])) !!}

                {!! BsForm::submit('Submit') !!}
                {!! BsForm::close() !!}
                @else
            @foreach(\Czone\Theme\Widgets\WidgetsRegistry::getWidgets() as $widget)
                <div>
                    <a href="{{url_merge(['widget' => $widget->getId()])}}">{{$widget->getId()}}</a>
                </div>
            @endforeach
            @endif
        </div>
    </div>
@endsection