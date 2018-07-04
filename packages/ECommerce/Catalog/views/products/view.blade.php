@extends('layouts.app', ['meta_description' =>  $product->metafields_description, 'show_promo_strip' => 1])
@section('title')
    {{!empty($product->metafields_title)?$product->metafields_title:$product->title}}
@endsection
@section('breadcrumbs', \DaveJamesMiller\Breadcrumbs\Facades\Breadcrumbs::render('product'))
@section('content')
<div class="product-view">

    <div id="product-details">
        <div class="col-md-4 col-xs-12">
            <div class="image-gallery-wrapper">
                <div>
                    <img data-image="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails['LARGE']:NULL)}}" data-zoom-image="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails['LARGE']:NULL)}}" id="big-image" class="img-responsive img-rounded" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails['LARGE']:NULL)}}"/>

                    {{--<pic-zoom url="{{isset($product->images[0])?$product->images[0]->file:''}}" :scale="3"></pic-zoom>--}}
                </div>
                <ul id="image-gallery">
                @foreach($product->images as $image)
                    @if(!$image)
                        @continue
                    @endif
                    <li>
                        <a href="javascript:void(0)" data-image="{{$image->file}}" data-big-image="{{$image->file_thumbnails['LARGE']}}"
                        onClick="updateBigImage(this);"
                        >
                            <img data-image="{{$image->file_thumbnails['SMALL']}}" data-zoom-image="{{$image->file}}" class="img-responsive img-thumbnail" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($image->file_thumbnails['SMALL'])}}"/>
                        </a>
                    </li>
                @endforeach
                </ul>
            </div>
        </div>
        <div class="product-primary-column product-shop col-md-8 col-xs-12">


            <div class="product-name">
                <h1>@{{product.title}}</h1>
            </div>
            <div class="sku availability in-stock sku-product">
                <div class="sku-availablity" v-if="product.sku">
                    <span class="label">SKU: </span>
                    <span class="value">@{{product.sku}} </span>
                </div>
                <div class="shipping-days hidden">
                    <p class="availability in-stock">Availability: <span> <span class="amstockstatus amsts_690">Ships in 15 days</span></span></p>
                </div>
            </div>

                <div class="bundle-top-price">
                    <div class="price-box">

                        <p class="old-price">
                            <span class="price-label">Regular Price:</span>
                            <span class="price" id="old-price-634323">{{config('catalog.currency_symbol')}}@{{product.compare_at_price?product.compare_at_price:product.price}}</span>
                        </p>

                        <p class="special-price">
                            <span class="price-label">Special Price</span>
                            <span class="price" id="product-price-634323">{{config('catalog.currency_symbol')}}@{{product.price}}</span>
                        </p>
                        <p v-if="product.compare_at_price" class="special-price off-percent"><span class="price"> @{{Math.round(((product.compare_at_price-product.price)/product.compare_at_price)*100)}}% Off</span></p>


                    </div>
                </div>

            <div class="product-view-sub-container">
                    <div id="variant-options" class="product-options wrapper-left-box">
                        <dl>
                        @foreach($product->attrs as $attr)
                                <dt><label class="required">{{$attr->title}}<em>*</em></label></dt>
                            <dd data-identifier="variant-option">
                                <div data-id="error-message" class="text-danger m-b-5 hidden">Please select atleast one {{$attr->title}}</div>
                                <div class="btn-group" data-toggle="buttons">
                                    @foreach($attr->attributeValues as $index => $attributeValue)
                                        <label class="btn btn-default btn-attribute-value" data-attribute="{{$attr->id}}" data-variants="@json($attributeValue->variants->pluck('id'))" onclick="activateOptions(this, {{$attributeValue->id}})">
                                            <input type="radio" name="attribute_values[{{$attr->id}}]" data-variants="@json($attributeValue->variants->pluck('id'))" value="{{$attributeValue->id}}" onchange="updateVariant(this)"/>{{$attributeValue->title}}
                                        </label>
                                    @endforeach
                                </div>
                            </dd>

                        @endforeach
                        </dl>


                    </div>
                <div class="view-add-to-cart-wrapper wrapper-right-box">
                    {!! BsForm::open() !!}
                    @if(!$product->variants->isEmpty())
                        <input type="hidden" name="has_variants" value="1"/>
                    @endif
                    <input type="hidden" name="product_id" :value="product.id">
                    <div class="product-qty">
                        {!! BsForm::select('quantity', null, array_combine(range(1, 100), range(1, 100))) !!}
                    </div>
                    <div class="view-add-to-cart-btn">
                        <button type="button" id="add_to_cart_btn" class="square-button" data-attribute-count="{{$product->attrs->count()}}" onClick="addToCart(event, this, '{{route('cart.add')}}')">@lang('Add To Cart')</button>
                    </div>
                    <div class="add-to-wishlist-wrapper m-t-15">
                        @component('watches::elements.add_button', ['watchable' => $product])
                        @endcomponent
                    </div>
                    <div class="product-help m-t-15">
                        <p>Know our <a href="{{route('pages.view', 'shipping-policy')}}" target="_blank">Shipping</a> and <a href="{{route('pages.view', 'return-policy')}}" target="_blank">Return</a> policy<br><span>Any Questions? <a href="{{route('contactUsForm.view')}}" target="_blank">Just Ask</a> </span></p>
                    </div>
                    {!! BsForm::close() !!}
                </div>
                <div class="product-description">
                    <h4>Product Highlights</h4>
                    {!! $product->description !!}
                </div>

            </div>


        </div>
        <div class="col-sm-12">
            <hr/>
            <h3>Related Products</h3>
            {!! block(\Czone\ECommerce\Catalog\Controllers\ProductsController::class, 'relatedProducts', compact('product')) !!}
        </div>
    </div>
</div>
    @endsection
@push('script')
{{--<script src="{{asset(theme_url('Ecommerce/Catalog/views/assets/web/jquery.elevatezoom.js'))}}"></script>--}}
<script>
    /*$(function() {
        $('#big-image').elevateZoom(
                {
                    gallery: 'image-gallery',
                    cursor: 'pointer',
                    response:true,
                    loadingIcon: '{{asset('images/vendor/slick-carousel/slick/ajax-loader.gif')}}'}
                )
    });*/

</script>

<script>
    var vm = new Vue({
        el: '#product-details',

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
                $(this).find('[data-id=error-message]').removeClass('hidden');
                passed = false;
                return false;
            }else{
                $(this).find('[data-id=error-message]').addClass('hidden');
            }
        })
        return passed;
    }

    function addToCart(evt, ele, url) {
        //Check validation
        if(validate()){
            $(ele).find('fa-spinner').removeClass('hidden');
            $.post(url, $(ele).closest('form').serialize(), function (data) {
                $(ele).find('fa-spinner').addClass('hidden');
                Vue.EventBus.$emit('cart_changed', data);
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
        if(gallery.find('.slick-slide[data-slick-index='+(currentIndex+1)+'][aria-hidden=\'true\']').length){
            gallery.slick('slickGoTo', gallery.slick('slickCurrentSlide')+1);
        }
        if(gallery.find('.slick-slide[data-slick-index='+(currentIndex-1)+'][aria-hidden=\'true\']').length){
            gallery.slick('slickGoTo', gallery.slick('slickCurrentSlide')-1);
        }
    }

    $(function ($) {
        $('#image-gallery').slick({
            // normal options...
            infinite: false,

            slidesToShow: 3,
            slidesToScroll: 1,
            // the magic
            responsive: [{

                breakpoint: 1024,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1,
                    infinite: false
                }

            }, {

                breakpoint: 600,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1
                }

            }, {

                breakpoint: 300,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1
                }

            }]
        });
    })



    //# sourceURL=productDetials.js
</script>
@endpush