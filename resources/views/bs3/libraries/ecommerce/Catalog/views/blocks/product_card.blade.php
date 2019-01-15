@php $item = $product->variant?$product->variant:$product @endphp
<ul class="row-container list-unstyled clearfix">
    <li class="row-left">
        <a href="{{isset($variantId) && $variantId?route('product.variantView', ['product' => $product->slug, 'variant_id' => $variantId]):route('product.view', ['slug' => $product->slug])}}" class="container_item">
            <img src="{{ \Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($item->image?$item->image->file_thumbnails[isset($thumbnail)?$thumbnail:'MEDIUM']:null)}}" class="img-responsive" alt="{{$item->image && $item->image->alt?$item->image->alt:$item->title}}">
            <span class="sale_banner">
                @if($item->regular_price > $item->price)
				    <span class="sale_text">Sale</span>
                @endif
			</span>
        </a>
        <div class="hbw">
            <span class="hoverBorderWrapper"></span>
        </div>
    </li>
    <li class="row-right parent-fly animMix">
        <div class="product-content-left">
            <a class="title-5" href="{{isset($variantId) && $variantId?route('product.variantView', ['product' => $product->slug, 'variant_id' => $variantId]):route('product.view', ['slug' => $product->slug])}}">{{$product->title}}</a>
            <span class="spr-badge" id="spr_badge_129323821155" data-rating="0.0">
															<span class="spr-starrating spr-badge-starrating"><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i></span>
															<span class="spr-badge-caption">
															No reviews </span>
															</span>
        </div>
        <div class="product-content-right">
            <div class="product-price">
                @if($product->variant)
                    <span class="price_sale">{{\Czone\Core\Api\Utils::getFormattedCurrency(config('catalog.variant_price')=='min_price' && $product->min_price? $product->min_price : $item->price) }}</span>
                @else
                    <span class="price_sale">{{\Czone\Core\Api\Utils::getFormattedCurrency($item->price) }}</span>
                @endif
                @if($item->regular_price > $item->price)
                    <del class="price_compare"> {{\Czone\Core\Api\Utils::getFormattedCurrency($item->regular_price) }}</del>
                @endif
            </div>
        </div>
        <div class="list-mode-description">
            {!! $product->description !!}
        </div>
        <div class="hover-appear">
            <form action="#" method="post">
                <div class="effect-ajax-cart">
                    <input name="quantity" value="1" type="hidden">
                    <a class="select-option" {!! \Czone\ECommerce\Catalog\CatalogHelper::productDetailLinkTarget() !!} href="{{isset($variantId) && $variantId?route('product.variantView', ['product' => $product->slug, 'variant_id' => $variantId]):route('product.view', ['slug' => $product->slug])}}"><i class="fa fa-th-list" title="Select Options"></i><span class="list-mode">Select Option</span></a>
                </div>
            </form>
            <div class="product-ajax-qs hidden-xs hidden-sm">
                <div data-href="{{isset($modalHref)?$modalHref:''}}" data-handle="{{$product->title}}" data-target="{{isset($modalTarget)?$modalTarget:''}}" class="quick_shop" data-toggle="modal">
                    <i class="fa fa-eye" title="Quick view"></i><span class="list-mode">Quick View</span>

                </div>
            </div>
            <a onclick="return addToWishList(this)" class="wish-list" href="{{route('watches.add', ['watchable_type' => $item->getTable(), 'watchable_id' => $item->getKey()])}}" title="wish list"><i class="fa fa-heart"></i><span class="list-mode">Add to Wishlist</span></a>
        </div>
    </li>
</ul>

@singlePush('script', 'card')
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
@endSinglePush