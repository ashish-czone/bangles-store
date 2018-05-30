<p>@php $_categories = \Czone\ECommerce\Catalog\Models\ProductCategory::where('level', 0)-&gt;with('children')-&gt;orderBy('title')-&gt;get(); @endphp @if(!$_categories-&gt;isEmpty())</p>
<ul class="sub-mega-menu">@foreach($_categories as $category)
<li>
<ul>
<li class="list-title" style="cursor: pointer;">{{$category-&gt;title}}</li>
@foreach($category-&gt;children as $child)
<li class="list-unstyled li-sub-mega"><a href="{{route('category.view', ['category' =&gt; $child-&gt;slug])}}">{{$child-&gt;title}}</a></li>
@endforeach</ul>
</li>
@endforeach</ul>
<p>@endif</p>