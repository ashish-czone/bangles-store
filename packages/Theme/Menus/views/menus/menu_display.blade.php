<ul class="nav navbar-nav hoverMenuWrapper {{isset($options['classes'])?$options['classes']:''}}">

    @foreach($menu->menuItems as $item)
        <li class="nav-item dropdown">
            <a href="{!! Route::has($item->route)?route($item->route, $item->params):(strpos($item->route, 'http')?$item->route:url('/'.$item->route)) !!}" class="dropdown-toggle dropdown-link" data-toggle="dropdown">
                <span>{{$item->alt_label?$item->alt_label:$item->title}}</span>
                @if(!$item->children->isEmpty())
                    <i class="fa fa-caret-down"></i>
                    <i class="sub-dropdown1 visible-sm visible-md visible-lg"></i>
                    <i class="sub-dropdown visible-sm visible-md visible-lg"></i>
                @endif
            </a>
            @if(!$item->children->isEmpty())
                <ul class="dropdown-menu">
                    @foreach($item->children as $child)
                        <li class=" dropdown li-sub-mega">
                            <a href="{!! Route::has($child->route)?route($child->route, $child->params):(strpos($child->route, 'http')?$item->child:url('/'.$child->route)) !!}" class="dropdown-toggle dropdown-link" data-toggle="dropdown">
                                <span>{{$child->alt_label?$child->alt_label:$child->title}}</span>
                                @if(!@$child->children->isEmpty())
                                    <i class="fa fa-angle-down"></i>
                                    <i class="sub-dropdown1 visible-sm visible-md visible-lg"></i>
                                    <i class="sub-dropdown visible-sm visible-md visible-lg"></i>
                                @endif
                            </a>
                            @if(!$child->children->isEmpty())
                                <ul class="dropdown-menu">
                                    @foreach($child->children as $innerChild)
                                        <li class="li-sub-mega">
                                            <a tabindex="-1" href="{!! Route::has($innerChild->route)?route($innerChild->route, $innerChild->params):(strpos($innerChild->route, 'http')?$innerChild->route:url('/'.$innerChild->route)) !!}">{{$innerChild->alt_label?$innerChild->alt_label:$innerChild->title}}</a>
                                        </li>
                                    @endforeach
                            </ul>
                            @endif
                        </li>
                    @endforeach
            </ul>
            @endif
        </li>
    @endforeach
</ul>