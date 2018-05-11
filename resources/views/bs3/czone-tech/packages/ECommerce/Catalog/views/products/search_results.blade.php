@extends('layouts.app', ['bodyClasses' => 'templateSearch notouch'])
@section('title')
    Search
@endsection
@section('content')
    <div id="content-wrapper-parent">
        <div id="content-wrapper">
            <!-- Content -->
            <div id="content" class="clearfix">
                <div id="breadcrumb" class="breadcrumb">
                    <div itemprop="breadcrumb" class="container">
                        <div class="row">
                            <div class="col-md-24">
                                <a href="{{route('home')}}" class="homepage-link" title="Back to the frontpage">Home</a>
                                <span>/</span>
                                <span class="page-title">Search Result Page</span>
                            </div>
                        </div>
                    </div>
                </div>

                <section class="content">
                    <div class="container">
                        <div class="row">
                            <div id="collection-content">
                                <div id="page-header">
                                    <h1 id="page-title">Search Result Page</h1>
                                </div>
                                <div class="collection-main-content">
                                    <div id="col-main" class="search search-page collection collection-page col-xs-24 col-sm-24">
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
                                                    <li class="element first no_full_width" data-alpha="Curabitur cursus dignis" data-price="25900">
                                                        @component('catalog::blocks.product_card', ['product' => $product, 'modalHref' => route('product.shortview', [$product->slug]), 'modalTarget' => '#search-quick-shop-modal'])
                                                        @endcomponent
                                                    </li>
                                                    @endforeach
                                                @endif


                                            </ul>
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
    <div id="search-quick-shop-modal" class="modal in" role="dialog" aria-hidden="false" tabindex="-1" data-width="800">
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
    $("#search-quick-shop-modal").on("show.bs.modal", function(e) {
        var link = $(e.relatedTarget);
        $("#search-quick-shop-modal .modal-body").html('')
        $("#search-quick-shop-modal .modal-body").load(link.data("href"));
    });
</script>
@endpush