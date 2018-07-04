<div class="slider">
    @foreach($products as $product)
    <div class="p-l-15 p-r-15">
        @component('catalog::blocks.product_card', ['product' => $product])
            @endcomponent
    </div>
        @endforeach
</div>
@push('script')
    <script>
        $(function ($) {
            $(".slider:not(.slick-initialized)").slick({

                // normal options...
                infinite: false,

                slidesToShow: 4,
                slidesToScroll: 3,

                // the magic
                responsive: [{

                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 2,
                        infinite: true
                    }

                }, {

                    breakpoint: 767,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1,
                        dots: true
                    }

                }, {

                    breakpoint: 376,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        dots: true
                    }

                }]
            });
        })

    </script>
    @endpush