@php
    $urls = collect([
                        [
                            'title' =>  'Products',
                            'url' =>  url('/admin/catalog/products/index'),
                            'permission' => Auth::user()->can('accessRule', [\Czone\ECommerce\Catalog\Models\Product::class, \Czone\ECommerce\Catalog\CatalogsConstants::PERM_PRODUCTS_VIEW])
                        ],

                        [
                            'title' =>  'Regenerate Thumbnails',
                            'url'   =>  route('products.beginRegenThumbnails'),
                            'permission' => Auth::user()->can('accessRule', [\Czone\ECommerce\Catalog\Models\Product::class, \Czone\ECommerce\Catalog\CatalogsConstants::PERM_PRODUCTS_UPDATE])
                        ],

                        [
                            'title' =>  'Categories',
                            'url'   =>  url('/admin/catalog/product_categories/index'),
                            'permission'    =>  Auth::user()->can('accessRule', [\Czone\ECommerce\Catalog\Models\ProductCategory::class, \Czone\ECommerce\Catalog\CatalogsConstants::PERM_PRODUCT_CATEGORIES_VIEW])
                        ],
                        [
                            'title' =>  'Attributes',
                            'url'   =>  url('/admin/attributes/attributes/index'),
                            'permission'    =>  Auth::user()->can('accessRule', [\Czone\Attributes\Models\Attribute::class, \Czone\Attributes\AttributesConstants::PERM_ATTRIBUTES_VIEW])
                        ],
                        [
                            'title' =>  'Tags',
                            'url'   =>  url('/admin/tags/tags/index'),
                            'permission'    => Auth::user()->can('accessRule', [\Czone\Core\Tags\Models\Tag::class, \Czone\Core\Tags\TagsConstants::PERM_TAGS_VIEW])
                        ]

                ]);

                /**
                    matches is getting used by inner urls of pkg eg: add, edit, delete
                */

    $matches    =  [
                        'admin/catalog/products/*',
                        'admin/catalog/product_categories/*',
                        'admin/attributes/attributes/*',
                        'admin/tags/tags/*'

                   ];

    $matched    =   false;

    foreach ($matches as $match)
    {
        if(is_string($match) && \Request::is($match))
        {
             $matched   =   true;
             break;
        }
    }

    $active = $urls->pluck('url')->contains(url()->current());

@endphp
@if($urls->pluck('permission')->contains(true))
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="#productsSubmenu" data-toggle="collapse" aria-expanded="{{$active    ||  $matched?'true':'false'}}">
        <i class="fa fa-clone"></i>
        Products
    </a>
    <ul class="{{$active    ||  $matched ? 'in':''}} collapse list-unstyled" id="productsSubmenu" aria-expanded="true" style="">

        @foreach($urls as $url)
            @if(!$url['permission'])
                @php continue;  @endphp
            @endif
            <li class="{{url($url['url']) == url()->current() ? 'active' : ''}}">
                <a href="{{url($url['url'])}}">
                    {{$url['title']}}
                </a>
            </li>
        @endforeach
    </ul>
@endif