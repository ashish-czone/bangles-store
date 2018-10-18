<div>
    <div v-if="variants.length" id="variant-options">
        @foreach($product->attrs as $attr)
            <div class="swatch color clearfix" data-option-index="{{$attr->id}}">
                <div class="header">
                    {{$attr->title}}
                </div>

                <div data-identifier="variant-option" class="item-attributes">
                    <div data-id="error-message" class="text-danger m-b-5" style="display: none">Please select {{$attr->title}}</div>
                    <select id="element_{{$attr->id}}" name="attribute_values[{{$attr->id}}]" onchange="updateVariant(this)" data-identifier="attribute-options" data-attribute="{{$attr->title}}">
                        {{--<option value="">Select {{$attr->title}}</option>--}}
                        @foreach($attr->attributeValues->sortBy('title') as $index => $attributeValue)
                            @php
                                $defaultAttributeValue = $product->variant->attributeValues->where('attribute_id', $attr->id)->first();
                            //dd($defaultAttributeValue);
                            @endphp
                            <option
                                    @if($defaultAttributeValue->id == $attributeValue->id)
                                    selected="selected"
                                    @endif
                                    data-attribute="{{$attr->id}}"
                                    value="{{$attributeValue->id}}"
                                    data-title="{{$attributeValue->title}}"
                                    data-variants="@json($attributeValue->variants->pluck('id'))">{{$attributeValue->title}}</option>

                        @endforeach
                    </select>
                    @if(strtolower($attr->title)=='size')
                        <div id="tabs_detail" style="float: none; text-align: center;margin: 0;">
                            <a style="text-decoration: underline" class="fancybox" href="#pop-three" >Size Charts</a>
                            <div id="pop-three" style="display: none;">
                                <img src="{{asset(theme_url('images/demo_870x580.jpg'))}}" alt="">
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>



@push('script')
    <script>

@if($context == 'view')
 var bxSlider = null;
 function applyBxSlider() {
     if(bxSlider){
         bxSlider.destroySlider();
     }
     if($('.full_width .slide-product-image').find('li').length){
         bxSlider = $('.full_width .slide-product-image').bxSlider({
             mode: 'vertical',
             slideWidth: 100,
             minSlides: 4,
             nextText: '<i class="fa fa-chevron-down btooltip" title="down"></i>',
             prevText: '<i class="fa fa-chevron-up btooltip" title="up"></i>',
             hideControlOnEnd: true,
             infiniteLoop: false,
             pager: false,
             slideMargin: 0,
             adaptiveHeight:true
         });
     }
 }

 @endif

 var owlCrausoel = null;
        function applyCarusoel() {
            // below code is from theme provided js function to handle slider
            /* Handle Moreview in Quickview */




            var gallerySelector = '#gallery_main_qs_{{$product->id}}';

            if(owlCrausoel = $(gallerySelector).data('owlCarousel'))
            {
                owlCrausoel.destroy();
                $(gallerySelector+' .owl-item').each(function(){
                  this.remove()
                })
            }

            if($(gallerySelector).find('.image-thumb').length){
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
        }

        var vm = new Vue({
            el: '#{{$id}}',

            data:{
                product: @json($product->variant?$product->variant:$product),
                variants: @json(count($product->variants) > 0?$product->variants:[]),
                quantity:1,
                defaultThumbImage:'{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL)}}',
                defaultZoomImage: '{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL)}}'
            },
            mounted: function(){
                if(this.product.images)
                {
                    applyCarusoel()
                    if($(this.$el).find('#big-image').length){
                        applyBxSlider();
                    }

                }
            },

            methods:{

                setVariantById(variantId){
                    if(!variantId){
                        this.product.id = null;
                        return false;
                    }
                    this.product = Object.assign({}, _.find(this.variants, function (variant) {
                        return variant.id === variantId;
                    }));

                    if($(this.$el).find('#big-image').length){
                        var ez = jQuery('#big-image').data('elevateZoom');
                        if(ez)
                        {
                            ez.swaptheimage(this.product.image?this.product.image.file_thumbnails['LARGE']:this.defaultZoomImage , this.product.image?this.product.image.file:this.defaultZoomImage);

                        }
                    }


                    this.$nextTick(function () {
                        if(this.product.images)
                        {
                            applyCarusoel()
                            if($(this.$el).find('#big-image').length) {
                                applyBxSlider();
                            }

                        }
                    })
                }
            }
        })
        $('#{{$id}}').data('vm', vm);

        //console.log($('#{{$id}}').data('vm'));
        var useSelect = true;
        if(useSelect){
            var selector = 'option:selected[value!=""]';
        }else{
            var selector = 'input[type=radio]:checked';
        }

        function updateQty(ele){
            var vm = $(ele).closest('.vue-instance').data('vm');
            vm.quantity =  parseFloat($(ele).val())
        }

        function validate(vm) {

            let passed = true;
            $.each($("*[data-identifier=variant-option]"), function () {


                if(!$(this).find(selector).length){
                    $(this).find('[data-id=error-message]').show();
                    passed = false;
                    return false;
                }else{
                    $(this).find('[data-id=error-message]').hide();
                }
            })
            if(!passed){
                return passed;
            }
            if(!vm.product.id){
                return false;
            }
            return passed;
        }


        function addToCart(evt, ele, url) {
            $('#add-to-cart-success').addClass('hidden');
            $('#add-to-cart-failed').addClass('hidden');
            var vm = $(ele).closest('.vue-instance').data('vm');
            //Check validation
            if(validate(vm) || vm.product.variants.length==0){
                $(ele).find('fa-spinner').removeClass('hidden');
                $.post(url, $(ele).closest('form').serialize(), function (data) {
                    $(ele).find('fa-spinner').addClass('hidden');
                    toastr.success('Product added to cart');
                    Vue.EventBus.$emit('cart_changed', data);
                    $('#add-to-cart-success').removeClass('hidden')
                }).fail(function (err) {
                    if(err.status==422)
                    {
                        data = JSON.parse(err.responseText)
                        for(i in data.errors)
                        {
                            toastr.error(data.errors[i][0])
                        }

                    }else{
                        toastr.error('An error occurred, please try later');
                    }

                    $('#add-to-cart-failed').removeClass('hidden');
                })

                evt.preventDefault();
            }

        }

        function updateVariant(element) {
            var vm = $(element).closest('.vue-instance').data('vm');
            $(element).closest('[data-identifier="variant-option"]').find('[data-id="error-message"]').hide();
            let attrCount = {{count($product->attrs)}};
            let checkedAttrs = $(element).closest('form').find(selector);
            if(checkedAttrs.length === attrCount){
                let variants = _.reduce(checkedAttrs, function (variants, ele) {
                    if(!variants){
                        return $(ele).data('variants');
                    }else{
                        return _.intersection(variants, $(ele).data('variants'));
                    }

                }, null);

                if(variants.length === 0){
                    vm.setVariantById(null);
                    /**
                     * in activateOptions method called below, we will automatically force the first matching variant
                     * to be selected. So there is no need to disable the add_to_cart button ever.
                     */
                    //$('#add-to-cart').attr('disabled', true);
                    //$('#add-to-cart-unavailable').show();
                }else{
                    vm.setVariantById(variants[0]);

                    $('#add-to-cart-unavailable').hide();
                    $('#add-to-cart').removeAttr('disabled');
                }

            }else{
                $('#add-to-cart-unavailable').hide();
                $('#add-to-cart').removeAttr('disabled');
            }

            $('#add-to-cart-success').addClass('hidden');
            $('#add-to-cart-failed').addClass('hidden');

            activateOptions($(element));
        }



    var variants = @json(count($product->variants) > 0?$product->variants:[]);

    function getSelectedAttributes(exclude) {
        var selected = {};
        var selector = "*[data-identifier=attribute-options]";
        if(exclude){
            selector += "[data-attribute!='"+exclude+"']";
        }
        $(selector).each(function () {
            selected[$(this).closest('select').attr('data-attribute')] = $(this).find('option:selected').text()

        })
        return selected;
    }

    function findVariant(selected) {
        var matched = _.find(variants, function (variant) {
            var matching = true;
            _.each(variant.attributes, function (attribute) {
                if(selected[attribute.name]){
                    matching = matching && (selected[attribute.name] === attribute.option);
                }

            })
            return matching;
        })
        return matched;
    }

    function activateOptions(ele) {
        $("*[data-identifier=attribute-options]").each(function () {
            var attribute = $(this).attr('data-attribute')
            var selected = getSelectedAttributes(attribute)
            $(this).find('option').each(function () {
                selected[attribute] = $(this).text()
                if(findVariant(selected)){
                    $(this).removeClass('disabled')
                }else{
                    $(this).addClass('disabled')
                }
            })
        })
        var variant = findVariant(getSelectedAttributes());
        if(!variant){
            var attribute = $(ele).attr('data-attribute')
            var selected = {};
            selected[attribute] = $(ele).find('option:selected').text();
            variant = findVariant(selected);
            _.each(variant.attributes, function (attribute) {
                var select = $("*[data-identifier=attribute-options][data-attribute='"+attribute.name+"']");
                select.val(select.find("option[data-title='"+attribute.option+"']").attr("value"));
            })
            vm.setVariantById(variant.id);
        }
    }

    if(variants.length)
    {
        activateOptions();
    }

        //# sourceURL=productDetails.js
    </script>
@endpush
@push('style')
<style>
    option.disabled{
        color: #999999;
    }
</style>
@endpush