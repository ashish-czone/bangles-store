
<ul class="list-unstyled components">
    @foreach(\Czone\Theme\Menus\Menus::getMenuSegments() as $key    =>  $menuSegment)
        @php
            $view = view($menuSegment['view']);
            if(!trim($view)){
                continue;
            }
        @endphp
    <li>
        {!! $view !!}
    </li>
    @endforeach
</ul>