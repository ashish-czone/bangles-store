

        <div>
            <div id="variant-options">
                @foreach($product->attrs as $attr)
                    <div class="swatch color clearfix" data-option-index="{{$attr->id}}">
                        <div class="header">
                            {{$attr->title}}
                        </div>

                        <div data-identifier="variant-option" class="item-attributes">
                            <div data-id="error-message" class="text-danger m-b-5" style="display: none">Please select {{$attr->title}}</div>
                            <select id="element_{{$attr->id}}" name="attribute_values[{{$attr->id}}]" onchange="updateVariant(this)">
                                <option value="">Select {{$attr->title}}</option>
                                @foreach($attr->attributeValues->sortBy('title') as $index => $attributeValue)
                                    @php
                                        $defaultAttributeValue = $product->variant->attributeValues->where('attribute_id', $attr->id)->first();
                                    //dd($defaultAttributeValue);
                                    @endphp
                                    <option
                                            @if($defaultAttributeValue->id == $attributeValue->id)
                                                    selected="selected"
                                            @endif
                                            value="{{$attributeValue->id}}" data-variants="@json($attributeValue->variants->pluck('id'))">{{$attributeValue->title}}</option>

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
        var vm = new Vue({
            el: '#{{$id}}',

            data:{
                product: @json($product->variant?$product->variant:$product),
                variants: @json(count($product->variants) > 0?$product->variants:[]),
                quantity:1,
                defaultThumbImage: '{{$product->image?$product->image->file_thumbnails['LARGE']:\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL)}}',
                defaultZoomImage: '{{$product->image?$product->image->file:\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl(NULL)}}'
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

                    var ez = jQuery('#big-image').data('elevateZoom');
                    ez.swaptheimage(this.product.image?this.product.image.file_thumbnails['LARGE']:this.defaultImage , this.product.image?this.product.image.file:this.defaultImage);
                }
            }
        });

        var useSelect = true;
        if(useSelect){
            var selector = 'option:selected[value!=""]';
        }else{
            var selector = 'input[type=radio]:checked';
        }

        function updateQty(value){
            vm.quantity =  parseFloat(value)
        }

        function validate() {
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
            //Check validation
            if(validate()){
                $(ele).find('fa-spinner').removeClass('hidden');
                $.post(url, $(ele).closest('form').serialize(), function (data) {
                    $(ele).find('fa-spinner').addClass('hidden');
                    toastr.success('Product added to cart');
                    Vue.EventBus.$emit('cart_changed', data);
                    $('#add-to-cart-success').removeClass('hidden')
                }).fail(function () {
                    toastr.error('An error occurred, please try later');
                    $('#add-to-cart-failed').removeClass('hidden');
                })

                evt.preventDefault();
            }

        }

        function updateVariant(element) {
            $(element).closest('[data-identifier="variant-option"]').find('[data-id="error-message"]').hide();
            let attrCount = {{count($product->attrs)}};
            let checkedAttrs = $(selector);
            if(checkedAttrs.length === attrCount){
                let variants = _.reduce(checkedAttrs, function (variants, ele) {
                    if(!variants){
                        return $(ele).data('variants');
                    }else{
                        return _.intersection(variants, $(ele).data('variants'));
                    }

                }, null);

                if(!variants.length){
                    vm.setVariantById(null);
                    $('#add-to-cart').attr('disabled', true);
                    $('#add-to-cart-unavailable').show();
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
        }




        //# sourceURL=productDetails.js
    </script>
@endpush