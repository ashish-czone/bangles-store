<ul class="row-container list-unstyled clearfix">
    <li class="row-left">
        <a href="{{route('product.view', [$product->slug])}}" class="container_item">
            <img src="{{ \Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails[\Czone\ECommerce\Catalog\Models\ProductImage::THUMB_IMAGE_GALLERY_BIG]:null)}}" class="img-responsive" alt="{{$product->image && $product->image->alt?$product->image->alt:$product->title}}">
            <span class="sale_banner">
                @if($product->compare_at_price)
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
            <a class="title-5" href="{{route('product.view', [$product->slug])}}">{{$product->title}}</a>
            <span class="spr-badge" id="spr_badge_129323821155" data-rating="0.0">
															<span class="spr-starrating spr-badge-starrating"><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i></span>
															<span class="spr-badge-caption">
															No reviews </span>
															</span>
        </div>
        <div class="product-content-right">
            <div class="product-price">
                <span class="price_sale">{{config('catalog.currency_symbol')}} {!! $product->price !!}</span>
                @if($product->compare_at_price)
                    <del class="price_compare">{{config('catalog.currency_symbol')}} {!! $product->compare_at_price !!}</del>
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
                    <button class="select-option" type="button" onclick="window.location.href='{{route('product.view', [$product->slug])}}'"><i class="fa fa-th-list" title="Select Options"></i><span class="list-mode">Select Option</span></button>
                </div>
            </form>
            <div class="product-ajax-qs hidden-xs hidden-sm">
                <div data-href="{{isset($modalHref)?$modalHref:''}}" data-handle="{{$product->title}}" data-target="{{isset($modalTarget)?$modalTarget:''}}" class="quick_shop" data-toggle="modal">
                    <i class="fa fa-eye" title="Quick view"></i><span class="list-mode">Quick View</span>

                </div>
            </div>
            <a class="wish-list" href="{{route('watches.add', ['watchable_type' => $product->getTable(), 'watchable_id' => $product->getKey()])}}" title="wish list"><i class="fa fa-heart"></i><span class="list-mode">Add to Wishlist</span></a>
        </div>
    </li>
</ul>