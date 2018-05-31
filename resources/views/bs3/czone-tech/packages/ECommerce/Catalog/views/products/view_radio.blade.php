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

            {!! \Czone\Theme\ThemeHelper::breadcrumbs(!$product->categories->isEmpty()?[
                       [
                           'title' =>  'Home',
                           'href'  =>  route('home')
                       ],
                       [
                           'title' => 'Catalog',
                           'href'  =>  route('category.view', ['category' => $product->categories[0]->slug])
                       ],
                       [
                            'title' =>  $product->title,
                            'href'  =>  '#'
                       ]
               ]:[
                       [
                           'title' =>  'Home',
                           'href'  =>  route('home')
                       ],
                       [
                            'title' =>  $product->title,
                            'href'  =>  '#'
                       ]]) !!}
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
                                        <div id="product-image" class="product-image row ">
                                            <div id="detail-left-column" class="hidden-xs left-coloum col-sm-6 col-sm-6 fadeInRight not-animated" data-animate="fadeInRight">
                                                <div id="gallery_main" class="product-image-thumb thumbs full_width ">
                                                    <ul class="slide-product-image">
                                                        @php $count=0  @endphp
                                                        @foreach($product->images as $img)
                                                            <li class="image">
                                                                <a href="{{$img->file}}" class="cloud-zoom-gallery {{!$count?'active':''}}">
                                                                    <img src="{{$img->file_thumbnails[\Czone\ECommerce\Catalog\Models\ProductImage::THUMB_IMAGE_GALLERY_SMALL]}}" alt="{{$img->alt?$img->alt:$product->title}}">
                                                                </a>
                                                            </li>
                                                            @php $count++ @endphp
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                            @if($product->image)
                                                <div class="image featured col-smd-12 col-sm-12 fadeInUp not-animated" data-animate="fadeInUp">
                                                    <img src="{{$product->image->file}}" alt="{{$product->image->alt?$product->image->alt:$product->title}}">
                                                </div>
                                            @endif

                                            <div id="gallery_main_mobile" class="visible-xs product-image-thumb thumbs mobile_full_width ">
                                                <ul style="opacity: 0; display: block;" class="slide-product-image owl-carousel owl-theme">
                                                    @if($product->image)
                                                        <li class="image">
                                                            <a href="{{$product->title}}" class="cloud-zoom-gallery active">
                                                                <img src="{{$product->image->file}}" alt="{{$product->image->alt?$product->image->alt:$product->title}}">
                                                            </a>
                                                        </li>
                                                    @endif

                                                </ul>
                                            </div>
                                            <div id="detail-right-column" class="right-coloum col-sm-6 fadeInLeft not-animated" data-animate="fadeInLeft">
                                                <div class="addthis_sharing_toolbox" data-url="#" data-title="Donec aliquam ante non | Jewelry - HTML Template">
                                                    <div id="atstbx" class="at-share-tbx-element addthis_32x32_style addthis-smartlayers addthis-animated at4-show">
                                                        <a class="at-share-btn at-svc-facebook"><span class="at4-icon aticon-facebook" title="Facebook"></span></a><a class="at-share-btn at-svc-twitter"><span class="at4-icon aticon-twitter" title="Twitter"></span></a><a class="at-share-btn at-svc-email"><span class="at4-icon aticon-email" title="Email"></span></a><a class="at-share-btn at-svc-print"><span class="at4-icon aticon-print" title="Print"></span></a><a class="at-share-btn at-svc-compact"><span class="at4-icon aticon-compact" title="More"></span></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div id="product-information" class="product-information row text-center ">
                                            <div id="product-header" class="clearfix">
                                                <div id="product-info-left">
                                                    <div class="description">
                                                        <span>Product Descriptions</span>
                                                        {!! $product->description !!}
                                                    </div>
                                                    <div class="relative">
                                                        <ul class="list-unstyled">
                                                            <li class="tags">
                                                                <span>Tags :</span>
                                                                @php $count=1  @endphp
                                                                @foreach($product->tags as $tag)
                                                                    <a href="#">
                                                                        {{$tag->title}}
                                                                        @if($count<count($product->tags))
                                                                            <span>,</span>
                                                                            @php $count++ @endphp
                                                                        @endif
                                                                    </a>
                                                                @endforeach

                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                                <div id="product-info-right">
                                                    <div itemprop="offers" itemscope="" itemtype="http://schema.org/Offer" class="col-sm-24 group-variants">
                                                        <meta itemprop="priceCurrency" content="USD">
                                                        <link itemprop="availability" href="http://schema.org/InStock">
                                                        {!! BsForm::open() !!}
                                                        <div id="product-actions-{{$product->id}}" class="options clearfix">


                                                            @if(!$product->variants->isEmpty())
                                                                <input type="hidden" name="has_variants" value="1"/>
                                                            @endif

                                                            <input type="hidden" name="product_id" :value="product.id">

                                                            <div>
                                                                <div id="variant-options">
                                                                    @foreach($product->attrs as $attr)
                                                                        <div class="swatch color clearfix" data-option-index="{{$attr->id}}">
                                                                            <div class="header">
                                                                                {{$attr->title}}
                                                                            </div>

                                                                            <div data-identifier="variant-option">
                                                                                <div data-id="error-message" class="text-danger m-b-5" style="display: none">Please select {{$attr->title}}</div>
                                                                                @foreach($attr->attributeValues as $index => $attributeValue)
                                                                                    <div data-value="green" class="swatch-element {{$attr->title}} {{$attributeValue->title}} available">

                                                                                        <input id="swatch-{{$index}}-{{$attributeValue->title}}" name="attribute_values[{{$attr->id}}]" data-variants="@json($attributeValue->variants->pluck('id'))" value="{{$attributeValue->id}}" onchange="updateVariant(this)" type="radio">
                                                                                        <label for="swatch-{{$index}}-{{$attributeValue->title}}" data-attribute="{{$attr->id}}" data-variants="@json($attributeValue->variants->pluck('id'))" onclick="activateOptions(this, {{$attributeValue->id}})">
                                                                                            {{$attributeValue->title}}<img class="crossed-out" src="{{ asset( theme_url('images/soldout.png'))}}" alt="">
                                                                                        </label>
                                                                                    </div>
                                                                                @endforeach
                                                                            </div>

                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>



                                                            <div class="quantity-wrapper clearfix">
                                                                <label class="wrapper-title">Quantity</label>
                                                                <div class="wrapper">
                                                                    <input id="quantity" name="quantity" value="1" maxlength="5" size="5" class="item-quantity" type="text">
                                                                    <span class="qty-group">
																		<span class="qty-wrapper">
																		<span data-original-title="Increase" class="qty-up btooltip" data-toggle="tooltip" data-placement="top" title="" data-src="#quantity">
																		<i class="fa fa-caret-right"></i>
																		</span>
																		<span data-original-title="Decrease" class="qty-down btooltip" data-toggle="tooltip" data-placement="top" title="" data-src="#quantity">
																		<i class="fa fa-caret-left"></i>
																		</span>
																		</span>
																		</span>
                                                                </div>
                                                            </div>

                                                            <div id="purchase-1293235843">
                                                                <div class="detail-price" itemprop="price">
                                                                    <span class="price">{{config('catalog.currency_symbol')}} @{{product.price}}</span>
                                                                </div>
                                                            </div>

                                                            <div class="others-bottom clearfix">
                                                                <button id="add-to-cart" class="btn btn-1" data-parent=".product-information" data-attribute-count="{{$product->attrs->count()}}" type="button" name="add" onClick="addToCart(event, this, '{{route('cart.add')}}')">Add to Cart<i class="fa fa-spin fa-spinner hidden"></i></button>
                                                            </div>

                                                            <p id="add-to-cart-success" class="text-success hidden">Item added successfully</p>
                                                            <p id="add-to-cart-failed" class="hidden text-danger">Error occured</p>

                                                        </div>
                                                        {!! BsForm::close() !!}
                                                        <div class="wls">

                                                            <a class="wish-list" href="{{route('watches.add', ['watchable_type' => $product->getTable(), 'watchable_id' => $product->getKey()])}}" title="wish list"><i class="fa fa-heart"></i><span class="list-mode">Add to Wishlist</span></a>
                                                            <span>|</span>
                                                            <a href="mailto:{{config('mail.from.address')}}"><i class="fa fa-envelope"></i> SEND EMAIL</a>
                                                        </div>
                                                    </div>
                                                    {{--<ul id="tabs_detail" class="tabs-panel-detail hidden-xs hidden-sm">
                                                        <li class="first">
                                                            <h5><a href="#pop-one" class="fancybox">Measurements &amp; Specs</a></h5>
                                                        </li>
                                                        <li>
                                                            <h5><a href="#pop-two" class="fancybox">Shipping &amp; Returns</a></h5>
                                                        </li>
                                                        <li>
                                                            <h5><a href="#pop-three" class="fancybox">Size Charts</a></h5>
                                                        </li>
                                                    </ul>
                                                    <div id="pop-one" style="display: none;">
                                                        <img src="{{ asset( theme_url('images/demo_870x580.png'))}}" alt="">
                                                    </div>
                                                    <div id="pop-two" style="display: none;">
                                                        <h5>Returns Policy</h5>
                                                        <p>
                                                            You may return most new, unopened items within 30 days of delivery for a full refund. We'll also pay the return shipping costs if the return is a result of our error (you received an incorrect or defective item, etc.).You should expect to receive your refund within four weeks of giving your package to the return shipper, however, in many cases you will receive a refund more quickly. This time period includes the transit time for us to receive your return from the shipper (5 to 10 business days), the time it takes us to process your return once we receive it (3 to 5 business days), and the time it takes your bank to process our refund request (5 to 10 business days).If you need to return an item, simply login to your account, view the order using the 'Complete Orders' link under the My Account menu and click the Return Item(s) button. We'll notify you via e-mail of your refund once we've received and processed the returned item.
                                                        </p>
                                                        <br>
                                                        <h5>Shipping</h5>
                                                        <p>
                                                            We can ship to virtually any address in the world. Note that there are restrictions on some products, and some products cannot be shipped to international destinations.When you place an order, we will estimate shipping and delivery dates for you based on the availability of your items and the shipping options you choose. Depending on the shipping provider you choose, shipping date estimates may appear on the shipping quotes page.Please also note that the shipping rates for many items we sell are weight-based. The weight of any such item can be found on its detail page. To reflect the policies of the shipping companies we use, all weights will be rounded up to the next full pound.
                                                        </p>
                                                    </div>
                                                    <div id="pop-three" style="display: none;">
                                                        <img src="{{ asset( theme_url('images/demo_870x580.png'))}}" alt="">
                                                    </div>--}}
                                                </div>
                                            </div>
                                        </div>


                                    </div>

                                    <!--------reviews-------->
                                    <!--------reviews-------->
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
    <script>
        var vm = new Vue({
            el: '#product',

            data:{
                product: @json(count($product->variants) > 0?$product->variants[0]:$product),
                variants: @json(count($product->variants) > 0?$product->variants:[]),
            },

            methods:{

                setVariantById(variantId){
                    this.product = _.find(this.variants, function (variant) {
                        return variant.id === variantId;
                    })

                }
            }
        });

        function validate() {
            let passed = true;
            $.each($("*[data-identifier=variant-option]"), function () {
                if(!$(this).find('input[type=radio]:checked').length){
                    $(this).find('[data-id=error-message]').show();
                    passed = false;
                    return false;
                }else{
                    $(this).find('[data-id=error-message]').hide();
                }
            })
            return passed;
        }

        function addToCart(evt, ele, url) {
            $('#add-to-cart-success').addClass('hidden');
            $('#add-to-cart-failed').addClass('hidden');
            //Check validation
            if(validate()){
                $(ele).find('fa-spinner').removeClass('hidden');
                $.post(url, $(ele).closest('form').serialize(), function (data) {
                    $(ele).find('fa-spinner').addClass('hidden');
                    Vue.EventBus.$emit('cart_changed', data);
                    $('#add-to-cart-success').removeClass('hidden')
                }).fail(function () {
                    $('#add-to-cart-failed').removeClass('hidden');
                })

                evt.preventDefault();
            }

        }

        function updateVariant(radio) {
            $(radio).closest('[data-identifier="variant-option"]').find('[data-id="error-message"]').hide();
            let attrCount = {{count($product->attrs)}};
            let checkedAttrs = $("input[type=radio]:checked");
            if(checkedAttrs.length === attrCount){
                let variants = _.reduce(checkedAttrs, function (variants, ele) {
                    if(!variants){
                        return $(ele).data('variants');
                    }else{
                        return _.intersection(variants, $(ele).data('variants'));
                    }

                }, null);
                vm.setVariantById(variants[0]);
            }
        }

        function activateOptions(ele) {
            var variants = $(ele).data('variants');
            $('*[data-attribute='+$(ele).data('attribute')+']').removeClass('active');
            $('*[data-attribute!='+$(ele).data('attribute')+'][data-variants]').each(function () {
                if(_.intersection($(this).data('variants'), variants).length > 0){
                    $(this).removeClass('disabled');
                }else{
                    $(this).removeClass('active').addClass('disabled');
                    $(this).removeAttr('checked');
                }
            })
            $(ele).removeClass('disabled').addClass('active');
            if($('#add_to_cart_btn').data('attributeCount') === $('.active.btn-attribute-value').length){
                //$('#add_to_cart_btn').removeAttr('disabled');
            }else{
                //$('#add_to_cart_btn').attr('disabled', true);
            }


        }


        function updateBigImage(e) {
            $('#big-image').attr('src', $(e).attr('data-big-image'));
            $('#big-image').attr('data-zoom-image', $(e).attr('data-big-image'));
            let currentIndex = $(e).closest('.slick-slide').data('slickIndex');
            let gallery = $('#image-gallery');
            if (gallery.find('.slick-slide[data-slick-index=' + (currentIndex + 1) + '][aria-hidden=\'true\']').length) {
                gallery.slick('slickGoTo', gallery.slick('slickCurrentSlide') + 1);
            }
            if (gallery.find('.slick-slide[data-slick-index=' + (currentIndex - 1) + '][aria-hidden=\'true\']').length) {
                gallery.slick('slickGoTo', gallery.slick('slickCurrentSlide') - 1);
            }
        }


        //# sourceURL=productDetails.js
    </script>
@endpush

@push('style')
    <style scoped>
        label[for="product-select-option-0"] { display: none; }
        #product-select-option-0 { display: none; }
        #product-select-option-0 + .custom-style-select-box { display: none !important; }
    </style>
@endpush

