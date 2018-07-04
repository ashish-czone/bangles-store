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
                                        <a href="./product.html" class="container_item">
                                            <img src="{{asset(theme_url('images/demo_375x375.png'))}}" class="img-responsive" alt="Curabitur cursus dignis">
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
                                            <a class="title-5" href="./product.html">Curabitur cursus dignis</a>
                                            <span class="spr-badge" id="spr_badge_12932382113" data-rating="0.0">
																<span class="spr-starrating spr-badge-starrating"><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i><i class="spr-icon spr-icon-star-empty" style=""></i></span>
																<span class="spr-badge-caption">
																No reviews </span>
																</span>
                                        </div>
                                        <div class="product-content-right">
                                            <div class="product-price">
                                                <span class="price_sale">$259.00</span>
                                                <del class="price_compare"> $300.00</del>
                                            </div>
                                        </div>
                                        <div class="list-mode-description">
                                            Nam libero tempore, cum soluta nobis est eligendi optio cumque nihil impedit quo minus id quod maxime placeat facere possimus, omnis amet voluptas assumenda est, omnis dolor repellendus quis nostrum. Temporibus autem quibusdam et aut officiis debitis aut rerum dolorem necessitatibus saepe eveniet ut et neque porro quisquam est, qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit, sed...
                                        </div>
                                        <div class="hover-appear">
                                            <form action="./product.html" method="post">
                                                <div class="effect-ajax-cart">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button class="select-option" type="button" onclick="window.location.href='product.html'"><i class="fa fa-th-list" title="Select Options"></i><span class="list-mode">Select Option</span></button>
                                                </div>
                                            </form>
                                            <div class="product-ajax-qs hidden-xs hidden-sm">
                                                <div data-href="./ajax/_product-qs.html" data-target="#quick-shop-modal" class="quick_shop" data-toggle="modal">
                                                    <i class="fa fa-eye" title="Quick view"></i><span class="list-mode">Quick View</span>
                                                </div>
                                            </div>
                                            <a class="wish-list" href="./account.html" title="wish list"><i class="fa fa-heart"></i><span class="list-mode">Add to Wishlist</span></a>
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
@push('script')

    @endpush