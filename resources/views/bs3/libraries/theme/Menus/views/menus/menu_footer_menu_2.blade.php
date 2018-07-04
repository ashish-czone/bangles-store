<ul class="list-unstyled list-styled {{isset($options['classes'])?$options['classes']:''}}">
    @foreach($menu->menuItems as $item)
        <li class="list-unstyled">
            <a href="{!! Route::has($item->route)?route($item->route, $item->params):$item->route !!}">{{$item->alt_label?$item->alt_label:$item->title}}</a>
        </li>
    @endforeach
</ul>