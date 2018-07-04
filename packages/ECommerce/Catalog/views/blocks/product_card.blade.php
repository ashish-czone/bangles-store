<div class="thumbnail">
    <div class="of-hidden pos-relative">
        <img class="img-responsive" src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails['LARGE']:null)}}" alt="{{$product->title}}" />
        <div class="block2-overlay trans-0-4">
            <a href="{{route('watches.add', ['watchable_type' => $product->getTable(), 'watchable_id' => $product->getKey()])}}" class="block2-btn-addwishlist hov-pointer trans-0-4">
                <i class="icon-wishlist icon_heart_alt fa fa-heart" aria-hidden="true"></i>
                <i class="icon-wishlist icon_heart dis-none fa fa-heart" aria-hidden="true"></i>
            </a>


                <div class="block2-btn-addcart w-size1 trans-0-4">
                    <!-- Button -->
                    <div class="flex-c-m size1 bg4 bo-rad-23 hov1 s-text1 trans-0-4 transparent">
                        @if(!$product->variant)
                            @component('cart::blocks.add_to_cart', ['product' => $product])
                            @endcomponent
                         @else
                            @component('catalog::blocks.product_detail_page_link', ['product' => $product])
                            @endcomponent
                        @endif
                    </div>

                </div>

        </div>
    </div>

    <div class="caption">
        <h4>
            <a href="{{route('product.view', [$product->slug])}}">{{$product->title}}</a>
        </h4>
        <div class="row">
            <div class="col-xs-12 col-md-6">
                <p class="lead">{{config('catalog.currency_symbol')}} {!! $product->price !!}</p>
            </div>
        </div>
    </div>
</div>