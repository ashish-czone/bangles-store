<div class="home-newproduct">
    <div class="container">
        <div class="group_home_products row">
            <div class="col-md-24">
                <div class="home_products">
                    @if($widget->title)
                    <h6 class="general-title">{{$widget->title}}</h6>
                    @endif
                    <div class="home_products_wrapper">
                        <div id="home_products">
                            @foreach($products as $product)
                            <div class="element no_full_width col-md-8 col-sm-8 not-animated" data-animate="fadeInUp" data-delay="0">
                                @component('catalog::blocks.product_card', ['product' => $product, 'modalHref' => route('product.shortview', [$product->slug]), 'modalTarget' => '#quick-shop-modal', 'thumbnail' => 'LARGE'])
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
