@extends('layouts.ajax')
@section('content')
<div class="quick-shop-modal-bg" style="display: none;">
                </div>
                <div class="row" id="product-overview-modal-{{$product->id}}">
                    <div class="col-md-12 product-image">
                        <div id="quick-shop-image" class="product-image-wrapper">
                            <a class="main-image">
                                <img class="img-zoom img-responsive image-fly" :src="product.image?product.image.file_thumbnails['LARGE']:'{{$product->image ? \Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image->file_thumbnails['LARGE']) : \Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL) }}'" :data-zoom-image="product.image?product.image.file_thumbnails['LARGE']:'{{$product->image ? \Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image->file_thumbnails['LARGE']) : \Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL) }}'"  alt="{{$product->image && $product->image->alt?$product->image->alt:$product->title}}"/>
                            </a>

                            <div id="gallery_main_qs_{{$product->id}}" class="product-image-thumb">
                                @foreach($product->images as $image)
                                    @if(!$image)
                                        @continue
                                    @endif
                                <a onclick="updateMainImage(this)" class="image-thumb active" data-image="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($image?$image->file_thumbnails['LARGE']:NULL)}}" data-zoom-image="{{$image->file}}">
                                    <img src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($image?$image->file_thumbnails['SMALL']:NULL)}}" alt="{{$image->alt?$image->alt:$product->title}}"/>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 product-information">
                        <h1 id="quick-shop-title"><span> <a href="{{route('product.view', [$product->slug])}}">{{$product->title}}</a></span></h1>
                        <div id="quick-shop-infomation" class="description">
                            <div id="quick-shop-description" class="text-left">
                                {!! $product->description !!}
                            </div>
                        </div>
                        <div id="quick-shop-container">
                            <div id="quick-shop-relative" class="relative text-left">
                                <ul class="list-unstyled">
                                    <li class="control-group vendor">
                                        <span class="control-label">Vendor :</span><a href="#"> {{$product->vendor}}</a>
                                    </li>
                                    <li class="control-group type">
                                        <span class="control-label">Type :</span><a href="#"> {{$product->product_type}}</a>
                                    </li>
                                </ul>
                            </div>

                                <div id="quick-shop-price-container" class="detail-price">
                                    <span class="price_sale">{{config('catalog.currency_symbol')}}@{{quantity * product.price}}</span><span v-if="product.compare_at_price" class="dash">/</span>
                                    <del v-if="product.compare_at_price" class="price_compare">{{config('catalog.currency_symbol')}}@{{quantity * product.compare_at_price}} </del>
                                </div>
                            {!! BsForm::open(['method' => 'post', 'route' => 'cart.add']) !!}
                                <div class="quantity-wrapper clearfix">
                                    <label class="wrapper-title">Quantity</label>
                                    <div class="wrapper">
                                        <input type="text" id="qs-quantity" size="5" class="item-quantity" name="quantity" value="1" onchange="updateQty(this.value)">
                                        <span class="qty-group">
											<span class="qty-wrapper">
											<span class="qty-up" title="Increase" data-src="#qs-quantity">
											<i class="fa fa-plus"></i>
											</span>
											<span class="qty-down" title="Decrease" data-src="#qs-quantity">
											<i class="fa fa-minus"></i>
											</span>
											</span>
											</span>
                                    </div>
                                </div>


                                <div id="quick-shop-variants-container" class="variants-wrapper">


                                    <div id="product-actions-{{$product->id}}" class="options clearfix">

                                        @if(!$product->variants->isEmpty())
                                            <input type="hidden" name="has_variants" value="1"/>
                                        @endif

                                        <input type="hidden" name="product_id" :value="product.id">

                                            @component('catalog::products.view_add_cart_form', ['product' => $product, 'id' => 'product-overview-modal-'.$product->id])
                                            @endcomponent

                                    </div>
                                    <div class="others-bottom">
                                        <input onClick="addToCart(event, this, '{{route('cart.add')}}')" data-parent=".product-information" data-attribute-count="{{$product->attrs->count()}}" id="quick-shop-add" class="btn small add-to-cart" type="button" name="add" value="Add to Cart" style="opacity: 1;">

                                        <p id="success" class="hidden text-success">Item added successfully</p>
                                        <p id="failed" class="hidden text-danger">Error occured</p>
                                    </div>


                                </div>
                            {!! BsForm::close() !!}

                        </div>
                    </div>
                </div>
                <script>
                    function updateMainImage(ele)
                    {
                        var image = $(ele).data('image')
                        $('.main-image img').attr('src', image)

                        //console.log(ele)
                    }
                    $( document ).ajaxStop(function() {


// below code is from theme provided js function to handle slider
                        /* Handle Moreview in Quickview */
                        var gallerySelector = '#gallery_main_qs_{{$product->id}}';

                        if($(gallerySelector).length){
                            imagesLoaded(gallerySelector, function() {
                                $(gallerySelector).owlCarousel({
                                    navigation : true,
                                    pagination: false,
                                    autoPlay: true,
                                    stopOnHover: true,
                                    items: 4,
                                    itemsDesktop : [1199,4],
                                    itemsDesktopSmall : [979,3],
                                    itemsTablet: [768,3],
                                    itemsTabletSmall: [540,2],
                                    itemsMobile : [360,1],
                                    scrollPerPage: true,
                                    navigationText: ['<span class="btooltip" title="Previous"></span>', '<span class="btooltip" title="Next"></span>'],
                                    afterInit: function(elem){
                                        if(touch == false){
                                            elem.find('.btooltip').tooltip();
                                        }
                                    }
                                });
                            });
                        }

                        handleQuantity()
                    })



                    //# sourceURL=preview.js
                </script>
    @endsection