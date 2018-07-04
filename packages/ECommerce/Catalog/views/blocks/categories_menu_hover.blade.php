@php
$categories = \Czone\ECommerce\Catalog\Models\ProductCategory::getRecursiveChildrenFromCollection();
@endphp
<ul class="nav navbar-nav">
    @foreach($categories as $category)
        @if(!$category->children->isEmpty())
            <li class="menu-link dropdown">
                <a href="{{route('category.view', [$category->slug])}}" class="dropdown-toggle" role="button" aria-haspopup="true" aria-expanded="false">{{$category->title}} <span class="caret"></span></a>
                <ul class="dropdown-menu menu_wrap_sub">
                    @foreach($category->children as $child)
                        <li><a href="{{route('category.view', [$child->slug])}}">{{$child->title}}</a></li>
                    @endforeach
                </ul>
            </li>
        @else
            <li><a href="{{route('category.view', [$category->slug])}}">{{$category->title}}</a></li>
        @endif
    @endforeach
</ul>