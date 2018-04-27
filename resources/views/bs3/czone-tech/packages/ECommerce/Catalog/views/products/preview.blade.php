<div id="product-overview-modal" class="modal in" role="dialog" aria-hidden="false" tabindex="-1" data-width="800">
    <div class="modal-backdrop in" style="height: 742px;">
    </div>
    <div class="modal-dialog rotateInDownLeft animated">
        <div class="modal-content">
            <div class="modal-header">
                <i class="close fa fa-times btooltip" data-toggle="tooltip" data-placement="top" title="" data-dismiss="modal" aria-hidden="true" data-original-title="Close"></i>
            </div>
            <div class="modal-body">
                <div class="quick-shop-modal-bg" style="display: none;">
                </div>
                <div class="row">
                    <div class="col-md-12 product-image">
                        <div id="quick-shop-image" class="product-image-wrapper">
                            <a v-if="product.image" class="main-image">
                                <img class="img-zoom img-responsive image-fly" :src="product.image.file" data-zoom-image="{{asset(theme_url('images/demo_354x354'))}}" alt=""/>
                            </a>

                            <div id="gallery_main_qs" class="product-image-thumb">
                                <a v-for="image in product.images" class="image-thumb active" :href="image.file" :data-image="image.file" :data-zoom-image="image.file">
                                    <img v-if="image.file_thumbnails" :src="image.file_thumbnails[thumb_small]" alt=""/>
                                </a>

                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 product-information">
                        <h1 id="quick-shop-title"><span> <a href="/products/curabitur-cursus-dignis">@{{product.title}}</a></span></h1>
                        <div id="quick-shop-infomation" class="description">
                            <div id="quick-shop-description" class="text-left">
                                @{{ product.description }}
                            </div>
                        </div>
                        <div id="quick-shop-container">
                            <div id="quick-shop-relative" class="relative text-left">
                                <ul class="list-unstyled">
                                    <li class="control-group vendor">
                                        <span class="control-label">Vendor :</span><a href="/collections/vendors?q=Vendor+1"> @{{product.vendor}}</a>
                                    </li>
                                    <li class="control-group type">
                                        <span class="control-label">Type :</span><a href="/collections/types?q=Sweaters+Wear"> @{{product.product_type}}</a>
                                    </li>
                                </ul>
                            </div>
                            <form action="{{route('cart.add')}}" method="post" class="variants" id="quick-shop-product-actions">
                                <input type="hidden" name="has_variants" :value="product.variants?1:0">
                                <input type="hidden" name="product_id" :value="product.id">
                                <input type="hidden" name="_token" value="{{csrf_token()}}">

                                <div id="quick-shop-price-container" class="detail-price">
                                    <span class="price_sale">{{config('catalog.currency_symbol')}} @{{ product.price }}</span><span class="dash">/</span><del class="price_compare">{{config('catalog.currency_symbol')}} @{{product.compare_at_price}} </del>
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

                                    <div v-for="attr in product.attrs" class="selector-wrapper">
                                        <label :for="'#quick-shop-variants-option-'+attr.id">@{{ attr.title }}</label>
                                        <div class="wrapper">
                                            <select name="attribute_values[]" class="single-option-selector" data-option="option1" :id="'#quick-shop-variants-option-'+attr.id" style="z-index: 1000; position: absolute; opacity: 0; font-size: 15px;">
                                                <option v-for="(attributeValue, inx) in attr.attributeValues" :value="attributeValue.id">@{{attributeValue.title}}</option>
                                            </select>
                                            <button type="button" class="custom-style-select-box" style="display: block; overflow: hidden;"><span class="custom-style-select-box-inner" style="width: 264px; display: inline-block;">select</span></button><i class="fa fa-caret-down"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="others-bottom">
                                    <input id="quick-shop-add" class="btn small add-to-cart" type="submit" name="add" value="Add to Cart" style="opacity: 1;">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('script')
<script>

    var vm = new Vue({
        el:'#product-overview-modal',
        data:{
            thumb_small:'{{\Czone\ECommerce\Catalog\Models\ProductImage::THUMB_IMAGE_GALLERY_SMALL}}',
            product: {}
        }
    });

    // Fill modal with content from link href
    $("#product-overview-modal").on("show.bs.modal", function(e) {
        var link = $(e.relatedTarget);
        $.get(link.data("href"))
                .done(function (data) {
                    vm.product = data;
                });
    });
</script>
@endpush