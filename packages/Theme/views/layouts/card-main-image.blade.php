@php
//contentDisplayMode- alwaysDisplayed, displayCenteredOnHover, slideInFromBelowOnHover
$options = [
    'contentDisplayMode' => 'alwaysDisplayed'
];
@endphp
<div class="card-main-image">
    <div class="card-image">
        <img src="{{$item->image}}"/>
    </div>
    <div class="card-content">
        <h3>{{$item->heading}}</h3>
        <h6>{{$item->sub_heading}}</h6>
        <p>{!! $item->description !!}</p>
        <p>{{$item->link}}</p>
    </div>
</div>
@singlePush('style', 'card-top-image-circle')
<style>
    .card-main-image{
        position: relative;
        overflow: hidden;
    }

    .card-main-image .card-content{
        position: absolute;
        transition: all .1s;
        opacity: 0;
        background-color: black;
        color: wheat;
        transform: translateY(-100%);
    }

    .card-main-image .card-image{
        min-height: 200px;
    }

    @if($options['contentDisplayMode'] === 'slideInFromBelowOnHover')
    .card-main-image .card-content{
        transform: translateY(0);
    }
    .card-main-image:hover .card-content{
        transform: translateY(-100%);
    }
    @elseif($options['contentDisplayMode'] === 'displayCenteredOnHover')
    .card-main-image .card-content{
        opacity: 0;
        transition: all .5s ease-in-out;
    }
    .card-main-image:hover .card-content{
        opacity: .7;
    }
    @endif

</style>
@endSinglePush