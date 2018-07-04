@php
$categories = \Czone\ECommerce\Catalog\Models\ProductCategory::getRecursiveChildrenFromCollection();
@endphp
<ul class="nav navbar-nav">
    @foreach($categories as $category)
        @if(!$category->children->isEmpty())
            <li class="dropdown">
                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">{{$category->title}} <span class="caret"></span></a>
                <ul class="dropdown-menu">
                    @foreach($category->children as $child)
                    <li><a href="{{route('category.view', [$child->slug])}}">{{$child->title}}</a></li>
                    @endforeach
                </ul>
            </li>
        @else
            <li><a href="{{route('category.view', [$child->slug])}}">{{$category->title}}</a></li>
        @endif
    @endforeach
</ul>