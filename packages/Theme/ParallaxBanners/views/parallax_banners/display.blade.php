@php
    $options = array_merge([
        'minHeight' => 400,
        'backgroundImage' => asset('images/Packages/Themes/ParallaxBanners/demo_1920X1280.png')
    ], $options);

@endphp
<div class="parallaxBackground">
    <div class="container">
        <div class="text-center clearfix">
            @if(isset($options['text']))
                {!!$options['text'] !!}
            @endif
        </div>
    </div>
</div>

@push('style')
    <style>
        #section-widget-{{$id}} .parallaxBackground{
            background: url({{$options['backgroundImage']}}) no-repeat center;
            width: 100%;
            min-height: {{$options['minHeight']}}px;
            background-attachment: fixed;
            background-position: 50% 80%;
            background-size: 140%;
        }

    </style>
@endpush