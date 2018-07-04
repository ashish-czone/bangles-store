@php
    $options = array_merge([
        'minHeight' => 300,
        'layout' => 'theme::layouts.card'
    ], $options);

@endphp
@singlePush('style', 'horizontal-grids-widget')
<style>
    .horizontal-grids-widget{
        display: flex;
        min-height: {{$options['minHeight']}}px;
    }

    .horizontal-grids-widget-container{
        display: flex;
        flex:1;
        flex-direction: column;
    }

    .horizontal-grids-widget-container > div{
        flex:1
    }

</style>
@endSinglePush
@php
$collection = $options['items'];
@endphp
{{--<div>@json($collection->slice(1, $options['container1_item_count']))</div>--}}
<div class="horizontal-grids-widget {{isset($options['classes'])?$options['classes']:NULL}}">

    <div class="horizontal-grids-widget-container">
        @foreach($collection->slice(0, $options['container1_item_count']) as $item)
            @php
                $item->image = $item->image?$item->image->file_thumbnails['SMALL']:NULL
            @endphp
            <div>
                @component($options['layout'], ['item' => $item])
                @endcomponent
            </div>
        @endforeach
    </div>
    <div class="horizontal-grids-widget-container">
        @foreach($collection->slice($options['container1_item_count']+1, $options['container2_item_count']) as $item)
            @php
                $item->image = $item->image?$item->image->file_thumbnails['SMALL']:NULL
            @endphp
            <div>
                @component($options['layout'], ['item' => $item])
                @endcomponent
            </div>
        @endforeach
    </div>

</div>