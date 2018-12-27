@extends('layouts.app', ['bodyClasses' => 'templateCollection notouch', 'meta_title' => $category->metafields_title, 'meta_description' => $category->metafields_description, 'meta_keywords' => $category->metafields_keywords])
@section('title')
{{$category->metafields_title}}
@endsection
@section('content')
    <div id="content-wrapper-parent">
    <div id="content-wrapper">
        <!-- Content -->
        <div id="content" class="clearfix">

            {!! \Czone\Theme\ThemeHelper::breadcrumbs([
                       [
                           'title' =>  'Home',
                           'href'  =>  route('home')
                       ],
                       [
                           'title' => $category->title,
                           'href'  =>  route('category.view', ['category' => $category->slug])
                       ]
               ]) !!}


            <section class="content">
                <div class="container">
                    <div class="row">
                        <div id="collection-content">
                            <div id="page-header">
                                <h1 id="page-title">{{$category->title}}</h1>
                            </div>
                            @if($category->category_image)
                                <div class="collection-warper col-sm-24 clearfix">
                                <div class="collection-panner">
                                    <img src="{{ $category->category_image->file }}" class="img-responsive" alt="{{$category->title}}" style="width: 100%">
                                </div>
                            </div>
                            @endif

                            <div class="collection-main-content">
                                <div id="prodcoll" class="col-sm-6 col-md-6 sidebar hidden-xs">
                                    <div class="group_sidebar">

                                            <!-- filter tags group -->
                                            @component('catalog::blocks.filters', ['category'=> $category, 'attributes'=> $attributes, 'vendors'=>$vendors, 'productTypes'=>$productTypes])
                                            @endcomponent


                                        <!--End sb-item-->
                                    </div><!--end group_sidebar-->
                                </div>

                                <div id="col-main" class="collection collection-page col-sm-18 col-md-18 no_full_width have-left-slidebar">
                                    <div class="container-nav clearfix">
                                        <div id="options" class="container-nav clearfix">
                                            <ul class="list-inline text-right">
                                                <li class="grid_list">
                                                    <ul class="list-inline option-set hidden-xs" data-option-key="layoutMode">
                                                        <li data-original-title="Grid" data-option-value="fitRows" id="goGrid" class="goAction btooltip active" data-toggle="tooltip" data-placement="top" title="">
                                                            <span></span>
                                                        </li>
                                                        <li data-original-title="List" data-option-value="straightDown" id="goList" class="goAction btooltip" data-toggle="tooltip" data-placement="top" title="">
                                                            <span></span>
                                                        </li>
                                                    </ul>
                                                </li>

                                                <li class="sortBy">
                                                    @php
                                                    $orders =   [
                                                            [
                                                            'sortBy' => 'price',
                                                            'sortDir' => 'asc',
                                                            'title' => 'Price: Low To High'
                                                            ],
                                                            [
                                                            'sortBy' => 'price',
                                                            'sortDir' => 'desc',
                                                            'title' => 'Price: High To Low'
                                                            ],
                                                            [
                                                            'sortBy' => 'created_at',
                                                            'sortDir' => 'desc',
                                                            'title' => 'Newest to Oldest'
                                                            ],
                                                            [
                                                            'sortBy' => 'created_at',
                                                            'sortDir' => 'asc',
                                                            'title' => 'Oldest to Newest'
                                                            ],
                                                            [
                                                            'sortBy' => 'title',
                                                            'sortDir' => 'asc',
                                                            'title' => 'Title: A-Z'
                                                            ],
                                                            [
                                                            'sortBy' => 'title',
                                                            'sortDir' => 'desc',
                                                            'title' => 'Title: Z-A'
                                                            ]
                                                         ]
                                                    @endphp
                                                    <div id="sortButtonWarper" class="dropdown-toggle" data-toggle="dropdown">
                                                        <strong class="title-6">View as</strong>
                                                        <button id="sortButton">

                                                                <span class="name">
                                                                    @foreach($orders as $order)
                                                                        @if(\Request::input('sortBy', 'created_at') == $order['sortBy'] && strtolower(\Request::input('sortDir', 'DESC')) == strtolower($order['sortDir']))
                                                                            {{$order['title']}}
                                                                        @endif
                                                                    @endforeach


                                                                </span>


                                                            <i class="fa fa-caret-down"></i>
                                                        </button>
                                                        <i class="sub-dropdown1"></i>
                                                        <i class="sub-dropdown"></i>
                                                    </div>
                                                    <div id="sortBox" class="control-container dropdown-menu">
                                                        <ul id="sortForm" class="list-unstyled option-set text-left list-styled" data-option-key="sortBy">
                                                            @foreach($orders as $order)
                                                            <li class="sort" data-url="{{url_merge(['sortBy' => $order['sortBy'], 'sortDir' => $order['sortDir']])}}" data-option-value="price" data-order="asc">{{$order['title']}}</li>
                                                            @endforeach

                                                        </ul>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div id="sandBox-wrapper" class="group-product-item row collection-full">
                                        <ul id="sandBox" class="list-unstyled">
                                            @if($products->isEmpty())
                                                <li class="element first no_full_width">
                                                    No Products Found
                                                </li>
                                            @else

                                                @foreach($products as $product)

                                                    <li class="element first no_full_width" data-alpha="{{$product->title}}" data-price="{{$product->price}}">
                                                        @component('catalog::blocks.product_card', ['variantId' => \Request::except(['page'])?$product->id:null, 'product' => $product, 'modalHref' => route('product.shortview', ['product' => $product->slug, 'variant_id' => \Request::except(['page'])?$product->id:null]), 'modalTarget' => '#card-quick-shop-modal'])
                                                        @endcomponent
                                                    </li>
                                                @endforeach
                                            @endif
                                        </ul>
                                        {{$products->hasPages()?$products->appends(Request::except('page'))->links():null}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
    <div id="card-quick-shop-modal" class="modal in" role="dialog" aria-hidden="false" tabindex="-1" data-width="800">
        <div class="modal-backdrop in" style="height: 742px;">
        </div>
        <div class="modal-dialog rotateInDownLeft animated">
            <div class="modal-content">
                <div class="modal-header">
                    <i class="close fa fa-times btooltip" data-toggle="tooltip" data-placement="top" title="" data-dismiss="modal" aria-hidden="true" data-original-title="Close"></i>
                </div>
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
<script>
    // Fill modal with content from link href
    $("#card-quick-shop-modal").on("show.bs.modal", function(e) {
        var link = $(e.relatedTarget);
        $("#card-quick-shop-modal .modal-body").html('')
        $("#card-quick-shop-modal .modal-body").load(link.data("href"));
    });
</script>
@endpush
