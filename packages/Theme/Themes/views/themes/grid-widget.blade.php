@php
    $options = array_merge([
        'columns' => 3,
        'layout' => 'theme::layouts.card'
    ], $options);

@endphp
@singlePush('style', 'horizontal-grids-widget')
<style>
    .grid-widget{
        display: flex;
    }

    .grid-widget-item {
        flex: 1 0 auto;
    }

    @media screen and (min-width: 992px){
        .grid-widget-item{
            flex-basis:{{100/$options['columns']}}%;
        }
    }

</style>
@endSinglePush
@php
$collection = $options['items'];
@endphp
{{--<div>@json($collection->slice(1, $options['container1_item_count']))</div>--}}
<div class="grid-widget {{isset($options['classes'])?$options['classes']:NULL}}">
    @foreach($collection as $item)
        <div class="grid-widget-item">
            @component($options['layout'], ['item' => $item])
                @endcomponent
        </div>
    @endforeach
</div>