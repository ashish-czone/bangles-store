@foreach ($widgets as $widget)
    @php
    $widgetObject = \Czone\Theme\Widgets\WidgetsRegistry::getWidget($widget->widget);
    @endphp
    <div class="section section-widget" id="section-widget-{{$widget->id}}">
        @if($widget->title)
            <div class="section-widget-heading">
                <h3>{!! $widget->title !!}</h3>
            </div>
        @endif
        {!! $widgetObject->display($widget->options, $widget->theme_position, $widget->id) !!}
    </div>
@endforeach