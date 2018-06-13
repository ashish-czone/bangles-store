<div class="home-feature">
    <div class="container">
        <div class="group_featured_products row">
            <div class="col-md-24">
                <div class="home_fp">
                    <h6 class="general-title">{{$title}}</h6>
                    <div class="home_fp_wrapper">
                        <div id="home_fp">
                            @foreach($products as $key=>$product)
                            <div class="element no_full_width not-animated" data-animate="fadeInUp" data-delay="{{$key*200}}">
                                @component('catalog::blocks.product_card', ['product' => $product, 'modalHref' => route('product.shortview', [$product->slug]), 'modalTarget' => '#quick-shop-modal', 'thumbnail' => 'MEDIUM'])
                                @endcomponent
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

