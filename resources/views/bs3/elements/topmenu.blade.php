@php
    $_categories = \Czone\ECommerce\Catalog\Models\ProductCategory::where('level', 0)->with('children')->orderBy('title')->get();

@endphp
@if(!$_categories->isEmpty())
        <ul class="sub-mega-menu">
            @foreach($_categories as $category)
            <li>
                <ul>
                    <li style="cursor: pointer" onclick="window.location.href='{{route('category.view', ['category' => $category->slug])}}'" class="list-title">{{$category->title}}</li>
                    @foreach($category->children as $child)
                    <li class="list-unstyled li-sub-mega">
                        <a href="{{route('category.view', ['category' => $child->slug])}}">{{$child->title}}</a>
                    </li>
                    @endforeach
                </ul>
            </li>
            @endforeach
        </ul>
@endif