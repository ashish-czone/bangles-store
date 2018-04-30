<div class="home-newproduct">
    <div class="container">
        <div class="group_home_products row">
            <div class="col-md-24">
                <div class="home_products">
                    <h6 class="general-title">New Products</h6>
                    <div class="home_products_wrapper">
                        <div id="home_products">
                            @foreach($products as $product)
                            <div class="element no_full_width col-md-8 col-sm-8 not-animated" data-animate="fadeInUp" data-delay="0">
                                <ul class="row-container list-unstyled clearfix">
                                    <li class="row-left">
                                        <a href="{{route('product.view', $product->slug)}}" class="container_item">
                                            <img src="{{\Czone\ECommerce\Catalog\Models\ProductImage::imageUrl($product->image?$product->image->file_thumbnails[\Czone\ECommerce\Catalog\Models\ProductImage::THUMB_IMAGE_GALLERY_BIG]:NULL)}}" class="img-responsive" alt="Curabitur cursus dignis">
                                            <span class="sale_banner">
															<span class="sale_text">Sale</span>
															</span>
                                        </a>
                                        <div class="hbw">
                                            <span class="hoverBorderWrapper"></span>
                                        </div>
                                    </li>
                                    <li class="row-right parent-fly animMix">
                                        <div class="product-content-left">
                                            <a class="title-5" href="{{route('product.view', $product->slug)}}">{{$product->title}}</a>
                                            <span class="spr-badge" id="spr_badge_12932382113" data-rating="0.0">
																<span class="spr-starrating spr-badge-starrating"><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i></span>
																<span class="spr-badge-caption">
																No reviews </span>
																</span>
                                        </div>
                                        <div class="product-content-right">
                                            <div class="product-price">
                                                <span class="price_sale">{{config('catalog.currency_symbol')}} {!! $product->price !!}</span>
                                                <del class="price_compare">{{config('catalog.currency_symbol')}} {!! $product->compare_at_price !!}</del>
                                            </div>
                                        </div>
                                        <div class="list-mode-description">
                                          {!! $product->description !!}
                                        </div>
                                        <div class="hover-appear">
                                            <form action="{{route('cart.add')}}" method="post">
                                                <div class="effect-ajax-cart">
                                                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                                    <input type="hidden" name="product_id" value="{{$product->getKey()}}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button class="select-option" type="submit"><i class="fa fa-th-list" title="Add to cart"></i><span class="list-mode">Add to cart</span></button>
                                                </div>
                                            </form>
                                            <div class="product-ajax-qs hidden-xs hidden-sm">
                                                <div data-href="{{route('product.shortview', [$product->slug])}}" data-target="#latest-quick-shop-modal" class="quick_shop" data-toggle="modal">
                                                    <i class="fa fa-eye" title="Quick view"></i><span class="list-mode">Quick View</span>
                                                </div>
                                            </div>
                                            <a class="wish-list" href="{{route('watches.add', ['watchable_type' => $product->getTable(), 'watchable_id' => $product->getKey()])}}" title="wish list"><i class="fa fa-heart"></i><span class="list-mode">Add to Wishlist</span></a>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="latest-quick-shop-modal" class="modal in" role="dialog" aria-hidden="false" tabindex="-1" data-width="800">
    <div class="modal-backdrop in" style="height: 742px;">
    </div>
    <div class="modal-dialog rotateInDownLeft animated">
        <div class="modal-content">
            <div class="modal-header">
                <i class="close fa fa-times btooltip" data-toggle="tooltip" data-placement="top" title="" data-dismiss="modal" aria-hidden="true" data-original-title="Close"></i>
            </div>
            <div class="modal-body">
            </div>
        </div>
    </div>
</div>

@push('script')
<script>



    // Fill modal with content from link href
    $("#latest-quick-shop-modal").on("show.bs.modal", function(e) {
        var link = $(e.relatedTarget);
        $("#latest-quick-shop-modal .modal-body").html('')
        $("#latest-quick-shop-modal .modal-body").load(link.data("href"));
    });
</script>
@endpush