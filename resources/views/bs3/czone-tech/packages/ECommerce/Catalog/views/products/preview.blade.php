    <div class="quick-shop-modal-bg" style="display: none;">
                </div>
                <div class="row" id="product-overview-modal-{{$product->id}}">
                    <div class="col-md-12 product-image">
                        <div id="quick-shop-image" class="product-image-wrapper">
                            <a v-if="product.image" class="main-image">
                                <img class="img-zoom img-responsive image-fly" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails[\Czone\ECommerce\Catalog\Models\ProductImage::THUMB_IMAGE_GALLERY_BIG]:NULL)}}" data-zoom-image="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails[\Czone\ECommerce\Catalog\Models\ProductImage::THUMB_IMAGE_GALLERY_BIG]:NULL)}}" alt=""/>
                            </a>

                            <div id="gallery_main_qs_{{$product->id}}" class="product-image-thumb">
                                @foreach($product->images as $image)
                                <a onclick="updateMainImage(this)" class="image-thumb active" data-image="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($image?$image->file_thumbnails[\Czone\ECommerce\Catalog\Models\ProductImage::THUMB_IMAGE_GALLERY_BIG]:NULL)}}" data-zoom-image="{{$image->file}}">
                                    <img src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($image?$image->file_thumbnails[\Czone\ECommerce\Catalog\Models\ProductImage::THUMB_IMAGE_GALLERY_BIG]:NULL)}}" alt="{{$image->alt?$image->alt:$product->title}}"/>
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
                                    <span class="price_sale">{{config('catalog.currency_symbol')}} @{{ product.price }}</span><span class="dash">/</span>
                                    <del v-if="product.compare_at_price" class="price_compare">{{config('catalog.currency_symbol')}} @{{product.compare_at_price}} </del>
                                </div>
                                <div class="quantity-wrapper clearfix">
                                    <label class="wrapper-title">Quantity</label>
                                    <div class="wrapper">
                                        <input type="text" id="qs-quantity" size="5" class="item-quantity" name="quantity" value="1">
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
                                                                    {{--<div class="tooltip">
                                                                        {{$attributeValue->title}}
                                                                    </div>--}}
                                                                    <input id="swatch-{{$attributeValue->id}}-{{$attributeValue->title}}-{{$index}}" name="attribute_values[{{$attr->id}}]" data-variants="@json($attributeValue->variants->pluck('id'))" value="{{$attributeValue->id}}" onchange="updateVariant(this)" type="radio">
                                                                    <label for="swatch-{{$attributeValue->id}}-{{$attributeValue->title}}-{{$index}}" data-attribute="{{$attr->id}}" data-variants="@json($attributeValue->variants->pluck('id'))" onclick="activateOptions(this, {{$attributeValue->id}})">
                                                                        {{$attributeValue->title}}<img class="crossed-out" src="{{ asset( theme_url('images/soldout.png'))}}" alt="">
                                                                    </label>
                                                                </div>
                                                            @endforeach
                                                        </div>

                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                    </div>
                                    <div class="others-bottom">
                                        <input onClick="addToCart(event, this, '{{route('cart.add')}}')" data-parent=".product-information" data-attribute-count="{{$product->attrs->count()}}" id="quick-shop-add" class="btn small add-to-cart" type="button" name="add" value="Add to Cart" style="opacity: 1;">

                                        <p id="success" class="hidden text-success">Item added successfully</p>
                                        <p id="failed" class="hidden text-danger">Error occured</p>
                                    </div>
                                    {!! BsForm::close() !!}
                                </div>

                        </div>
                    </div>
                </div>
                <script>
                        var vm = new Vue({
                            el: '#product-overview-modal-{{$product->id}}',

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

                        var context = $('#product-overview-modal-{{$product->id}}');


                        function validate() {
                            let passed = true;
                            $.each(context.find("*[data-identifier=variant-option]"), function () {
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
                            //Check validation
                            context.find('#success, #failed').addClass('hidden');
                            if(validate()){
                                $(ele).find('fa-spinner').removeClass('hidden');
                                $.post(url, $(ele).closest('form').serialize(), function (data) {
                                    $(ele).find('fa-spinner').addClass('hidden');
                                    Vue.EventBus.$emit('cart_changed', data);
                                    context.find('#success').removeClass('hidden')
                                }).fail(function(error){
                                    context.find('#failed').removeClass('hidden')
                                })
                                evt.preventDefault();
                            }

                        }

                        function updateVariant(radio) {
                            $(radio).closest('[data-identifier="variant-option"]').find('[data-id="error-message"]').hide();
                            let attrCount = {{count($product->attrs)}};
                            let checkedAttrs = context.find("input[type=radio]:checked");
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
                            context.find('*[data-attribute='+$(ele).data('attribute')+']').removeClass('active');
                            context.find('*[data-attribute!='+$(ele).data('attribute')+'][data-variants]').each(function () {
                                if(_.intersection($(this).data('variants'), variants).length > 0){
                                    $(this).removeClass('disabled');
                                }else{
                                    $(this).removeClass('active').addClass('disabled');
                                    $(this).removeAttr('checked');
                                }
                            })
                            $(ele).removeClass('disabled').addClass('active');
                            if(context.find('#add_to_cart_btn').data('attributeCount') === context.find('.active.btn-attribute-value').length){
                                //$('#add_to_cart_btn').removeAttr('disabled');
                            }else{
                                //$('#add_to_cart_btn').attr('disabled', true);
                            }


                        }


                        function updateBigImage(e) {
                            context.find('#big-image').attr('src', $(e).attr('data-big-image'));
                            context.find('#big-image').attr('data-zoom-image', $(e).attr('data-big-image'));
                            let currentIndex = $(e).closest('.slick-slide').data('slickIndex');
                            let gallery = context.find('#image-gallery');
                            if (gallery.find('.slick-slide[data-slick-index=' + (currentIndex + 1) + '][aria-hidden=\'true\']').length) {
                                gallery.slick('slickGoTo', gallery.slick('slickCurrentSlide') + 1);
                            }
                            if (gallery.find('.slick-slide[data-slick-index=' + (currentIndex - 1) + '][aria-hidden=\'true\']').length) {
                                gallery.slick('slickGoTo', gallery.slick('slickCurrentSlide') - 1);
                            }
                        }

                        function updateMainImage(ele)
                        {
                            var image = $(ele).data('image')
                            context.find('.main-image img').attr('src', image)

                            //console.log(ele)
                        }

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
                    //# sourceURL=preview.js
                </script>
