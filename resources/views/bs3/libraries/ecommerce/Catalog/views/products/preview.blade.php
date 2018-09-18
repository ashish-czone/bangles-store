@extends('layouts.ajax')
@section('content')
<div class="quick-shop-modal-bg" style="display: none;">
                </div>
                <div class="row vue-instance" id="productoverviewmodal{{$product->id}}">
                    <div class="col-md-12 product-image">
                        <div id="quick-shop-image" class="product-image-wrapper">
                            <a class="main-image">
                                <img class="img-zoom img-responsive image-fly" :src="product.image?product.image.file_thumbnails['LARGE']:defaultZoomImage" :data-zoom-image="product.image?product.image.file_thumbnails['LARGE']:defaultZoomImage"  :alt="product.image && product.image.alt?product.image.alt:product.title"/>
                            </a>
                            <div id="gallery_main_qs_{{$product->id}}" class="product-image-thumb">

                                <a v-for="(img, i) in product.images" onclick="return updateMainImage(this)" v-if="img" :href="img.file" :class="i==0 ? 'active image-thumb' : 'image-thumb'" :data-image="img.file_thumbnails.LARGE" :data-zoom-image="img.file" >
                                    <img :src="img.file_thumbnails.SMALL" :alt="img.alt?img.alt:product.title">
                                </a>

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
                                    <span class="price_sale">{{config('catalog.currency_symbol')}}@{{quantity * product.price}}</span><span v-if="product.regular_price" class="dash">/</span>
                                    <del v-if="product.regular_price" class="price_compare">{{config('catalog.currency_symbol')}}@{{quantity * product.regular_price}} </del>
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
                                    <div v-if="!parseInt(product.quantity)" style="text-align: center" class="text-danger">Out Of Stock</div>

                                    @if(config('catalog.show_quantity'))
                                        <div v-if="parseInt(product.quantity)" style="text-align: center" class="">Available Quantity: @{{ product.quantity }}</div>
                                    @endif
                                </div>



                                <div id="quick-shop-variants-container" class="variants-wrapper">


                                    <div id="product-actions-{{$product->id}}" class="options clearfix">

                                        @if(!$product->variants->isEmpty())
                                            <input type="hidden" name="has_variants" value="1"/>
                                        @endif

                                        <input type="hidden" name="product_id" :value="product.id">

                                            @component('catalog::products.view_add_cart_form', ['product' => $product, 'id' => 'productoverviewmodal'.$product->id, 'context' => 'preview'])
                                            @endcomponent

                                    </div>
                                    <div class="others-bottom">
                                        <input onClick="addToCart(event, this, '{{route('cart.add')}}')" data-parent=".product-information" data-attribute-count="{{$product->attrs->count()}}" id="quick-shop-add" class="btn small add-to-cart" type="button" name="add" value="Add to Cart" style="opacity: 1;">

                                        <p id="success" class="hidden text-success">Item added successfully</p>
                                        <p id="failed" class="hidden text-danger">{{--Error occured--}}</p>
                                    </div>


                                </div>
                            {!! BsForm::close() !!}

                        </div>
                    </div>
                </div>
                <script>
                    function updateMainImage(ele)
                    {
                        var image = $(ele).attr('data-image')
                        $(ele).closest('.vue-instance').find('.main-image img').attr('src', image)
                        return false;
                    }
                    
                    $( document ).ajaxStop(function() {

                        handleQuantity()
                    })



                    //# sourceURL=preview.js
                </script>
    @endsection