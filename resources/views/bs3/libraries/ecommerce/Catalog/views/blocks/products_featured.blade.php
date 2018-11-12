<div class="home-feature">
    <div class="container">
        <div class="group_featured_products row">
            <div class="col-md-24">
                <div class="home_fp">
                    @if($widget->title)
                    <h6 class="general-title" style="margin-top: 0;">{{$widget->title}}</h6>
                    @endif
                    <div class="home_fp_wrapper">
                        <div id="home_fp_{{$widget->id}}">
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

@push('script')
<script>
    $(function(){
        /* Handle Featured Products */
        if($('#home_fp_{{$widget->id}}').length){
            imagesLoaded('#home_fp_{{$widget->id}}', function() {
                $("#home_fp_{{$widget->id}}").owlCarousel({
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
    })
</script>
@endpush