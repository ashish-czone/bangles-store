@extends('layouts.app', ['bodyClasses' => 'templateProduct notouch', 'meta_description' =>  $product->metafields_description, 'meta_title' => $product->metafields_title, 'meta_keywords' => $product->metafields_keywords])
@section('title')
    {{!empty($product->metafields_title)?$product->metafields_title:$product->title}}
@endsection
@section('content')
    <div id="content-wrapper-parent">
        <div id="content-wrapper">
            <!-- Content -->
            <div id="content" class="clearfix">
                <!-------BREADCRUMB------->

            {!! \Czone\Theme\ThemeHelper::breadcrumbs([
                       [
                           'title' =>  'Home',
                           'href'  =>  route('home')
                       ],
                       [
                            'title' =>  $product->title,
                            'href'  =>  '#'
                       ]])

                       !!}
            <!-------BREADCRUMB------->

                <section class="content">

                    <div id="product-details" class="container">
                        <div class="row">
                            <div id="col-main" class="product-page col-xs-24 col-sm-24 ">
                                <div itemscope="" itemtype="http://schema.org/Product">
                                    <meta itemprop="url" content="/#">
                                    <div id="product" class="content clearfix">
                                        <h1 id="page-title" class="text-center">
                                            <span itemprop="name">{{$product->title}}</span>
                                        </h1>
                                        <div class="product-details">
                                        <div id="product-image" class="product-image row ">
                                            <div id="detail-left-column" class="hidden-xs left-coloum col-sm-6 col-sm-6 fadeInRight not-animated" data-animate="fadeInRight">
                                                <div id="gallery_main" class="product-image-thumb thumbs full_width ">

                                                    <ul class="slide-product-image">

                                                        @foreach($product->images as $index => $img)
                                                            @if($img)
                                                            <li class="image">
                                                                <a href="{{$img->file}}" class="cloud-zoom-gallery {{($index == 0)?'active':''}}">
                                                                    <img data-big-image="{{$img->file_thumbnails['LARGE']}}" data-zoom-image="{{$img->file}}" src="{{$img->file_thumbnails['SMALL']}}" alt="{{$img->alt?$img->alt:$product->title}}">
                                                                </a>
                                                            </li>
                                                            @endif
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>


                                            <div class="image featured col-smd-18 col-sm-18 fadeInUp not-animated" data-animate="fadeInUp">
                                                <img id="big-image" :src="product.image?product.image.file_thumbnails['LARGE']:'{{$product->image ? \Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image->file_thumbnails['LARGE']) : \Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL) }}'" :data-zoom-image="product.image?product.image.file_thumbnails['LARGE']:'{{$product->image ? \Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image->file_thumbnails['LARGE']) : \Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL) }}'" alt="{{$product->image?$product->image->alt:$product->title}}">
                                            </div>

                                            @if($product->image)
                                                <div class="image featured col-smd-18 col-sm-18 fadeInUp not-animated" data-animate="fadeInUp">
                                                    <img id="big-image" src="{{$product->image->file_thumbnails['LARGE']}}" data-zoom-image="{{$product->image->file}}" alt="{{$product->image?$product->image->alt:$product->title}}">
                                                </div>
                                            @endif

                                            <div id="gallery_main_mobile" class="visible-xs product-image-thumb thumbs mobile_full_width col-xs-24">
                                                <ul style="opacity: 0; display: block;" class="slide-product-image owl-carousel owl-theme">
                                                    @foreach($product->images as $index => $img)
                                                        <li class="image">
                                                            <a href="{{$img->file}}" class="cloud-zoom-gallery {{($index == 0)?'active':''}}">
                                                                <img data-big-image="{{$img->file_thumbnails['LARGE']}}" data-zoom-image="{{$img->file}}" src="{{$img->file_thumbnails['SMALL']}}" alt="{{$img->alt?$img->alt:$product->title}}">
                                                            </a>
                                                        </li>
                                                    @endforeach

                                                </ul>
                                            </div>

                                        </div>

                                        <div id="product-information" class="product-information row">
                                            <div class="clearfix col-sm-24">
                                                <div>
                                                    <div class="description">
                                                        {!! $product->description !!}
                                                    </div>


                                                    <div itemprop="offers" class="group-variants">

                                                        {!! BsForm::open(['method' => 'post', 'route' => 'cart.add']) !!}
                                                        <div id="product-actions-{{$product->id}}" class="options clearfix">


                                                            @if(!$product->variants->isEmpty())
                                                                <input type="hidden" name="has_variants" value="1"/>
                                                            @endif

                                                            <input type="hidden" name="product_id" :value="product.id">
                                                            @component('catalog::products.view_add_cart_form', ['product' => $product, 'id' => 'product'])
                                                            @endcomponent
                                                            <div class="quantity-wrapper clearfix">
                                                                <label class="wrapper-title">Quantity</label>
                                                                <div class="wrapper">
                                                                    <input id="quantity" value="1" name="quantity" onchange="updateQty(this.value)" maxlength="5" size="5" class="item-quantity" type="text" />
                                                                    <span class="qty-group">
																		<span class="qty-wrapper">
																		<span data-original-title="Increase" class="qty-up btooltip" data-toggle="tooltip" data-placement="top" title="" data-src="#quantity">
																		<i class="fa fa-plus"></i>
																		</span>
																		<span data-original-title="Decrease" class="qty-down btooltip" data-toggle="tooltip" data-placement="top" title="" data-src="#quantity">
																		<i class="fa fa-minus"></i>
																		</span>
																		</span>
																		</span>
                                                                </div>
                                                            </div>

                                                            <div id="purchase-1293235843">
                                                                <div class="detail-price" itemprop="price">
                                                                    <span class="price"> {{config('catalog.currency_symbol')}}@{{quantity * product.price}}</span><span v-if="product.compare_at_price" class="dash">/</span>
                                                                    <del v-if="product.compare_at_price" class="price_compare">{{config('catalog.currency_symbol')}}@{{quantity * product.compare_at_price}} </del>
                                                                </div>
                                                            </div>

                                                            <div class="others-bottom clearfix">
                                                                <button id="add-to-cart" class="btn btn-1" data-parent=".product-information" data-attribute-count="{{$product->attrs->count()}}" type="button" name="add" onClick="addToCart(event, this, '{{route('cart.add')}}')">Add to Cart<i class="fa fa-spin fa-spinner hidden"></i></button>
                                                            </div>

                                                            <p id="add-to-cart-success-" class="text-success hidden">Item added successfully</p>
                                                            <p id="add-to-cart-failed" class="hidden text-danger">Error occured</p>
                                                            <p id="add-to-cart-unavailable" class="text-danger" style="display: none">Variant not available</p>
                                                        </div>
                                                        {!! BsForm::close() !!}
                                                        <div class="wls">

                                                            <a onclick="return addToWishList(this)" class="wish-list" href="{{route('watches.add', ['watchable_type' => $product->getTable(), 'watchable_id' => $product->getKey()])}}" title="wish list"><i class="fa fa-heart"></i><span class="list-mode">Add to Wishlist</span></a>
                                                            <span>|</span>
                                                            <a href="mailto:{{config('mail.from.address')}}"><i class="fa fa-envelope"></i> SEND EMAIL</a>
                                                        </div>
                                                    </div>


                                                </div>
                                            </div>
                                        </div>
                                        </div>

                                    </div>
                                </div>

                                <!-- Related Products -->
                            {!! block(\Czone\ECommerce\Catalog\Controllers\ProductsController::class, 'relatedProducts', compact('product')) !!}
                            <!-- Related Products -->
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script type="application/javascript" src="{{asset(theme_url('js/jquery.elevatezoom.js'))}}"></script>
<script>
    $(function () {
        $('#big-image').elevateZoom();
    })
</script>
<script>

    function addToWishList(ele)
    {
        window.event.preventDefault()

        var url = $(ele).attr('href')
        if(url)
        {
            $.post(url, {}, function (data) {
                $(ele).find('fa-spinner').addClass('hidden');
                toastr.success('Product added to wishlist');
            }).fail(function (error) {
                if(error.status==423)
                {
                    toastr.error(error.responseText)
                    return 0;
                }
                if(error.status==401)
                {
                    toastr.error('Unauthorized please login')
                    return 0;
                }
                toastr.error('An error occurred, please try later');
            })
        }
    }

</script>

@endpush

@push('style')
<style scoped>
    label[for="product-select-option-0"] { display: none; }
    #product-select-option-0 { display: none; }
    #product-select-option-0 + .custom-style-select-box { display: none !important; }

    @media all and (min-width: 767px){
        .product-details{
            display: flex;
        }
        .product-details .product-image{
            flex:1.5;
            margin: 0;
        }
        .product-details .product-information{
            flex:1;
            margin: 0;
        }
    }

    .item-attributes{
        flex:1;
    }
    .item-attributes select{
        width: 100%;
    }
    .product-information .quantity-wrapper{
        text-align: center;
    }
    #product-information .quantity-wrapper div.wrapper{
        margin: 0 auto;
    }
    #product-information .detail-price{
        text-align: center;
    }
    #product-information .wls{
        text-align: center;
    }

    #product-image, #product-image .image.featured{
        text-align: center;
    }

</style>
@endpush

