<div class="slide1">
    <div class="wrap-slick1">
        <div class="slick1" id="slick-theme-banner">
            @foreach($banners as $banner)
            <div class="item-slick1 background-image" style="background-image: url({{$banner->image}});">
                <div class="wrap-content-slide1 flex-col-c-m p-l-15 p-r-15 p-t-50 p-b-70">
						<span class="caption1-slide1 m-text1 t-center animated visible-false m-b-15" data-appear="fadeInDown">
							{!! $banner->top_text !!}
						</span>

                    <h2 class="caption2-slide1 xl-text1 t-center animated visible-false m-b-37" data-appear="fadeInUp">
                        {!! $banner->center_text !!}
                    </h2>

                    <div class="wrap-btn-slide1 w-size1 animated visible-false" data-appear="zoomIn">
                        <!-- Button -->
                        <a href="{{url($banner->link?$banner->link:'/#')}}" class="flex-c-m size2 bo-rad-23 s-text2 bgwhite hov1 trans-0-4">
                            {!! $banner->link_text !!}
                        </a>
                    </div>
                </div>
            </div>
            @endforeach


        </div>
    </div>
</div>
@push('script')
<script>
    $(function ($) {

        var itemSlick1 = $('#slick-theme-banner').find('.item-slick1');
        var action1 = [];
        var action2 = [];
        var action3 = [];
        var cap1Slide1 = [];
        var cap2Slide1 = [];
        var btnSlide1 = [];

        for(var i=0; i<itemSlick1.length; i++) {
            cap1Slide1[i] = $(itemSlick1[i]).find('.caption1-slide1');
            cap2Slide1[i] = $(itemSlick1[i]).find('.caption2-slide1');
            btnSlide1[i] = $(itemSlick1[i]).find('.wrap-btn-slide1');
        }


        $('#slick-theme-banner').on('init', function(){

            action1[0] = setTimeout(function(){
                $(cap1Slide1[0]).addClass($(cap1Slide1[0]).data('appear') + ' visible-true');
            },200);

            action2[0] = setTimeout(function(){
                $(cap2Slide1[0]).addClass($(cap2Slide1[0]).data('appear') + ' visible-true');
            },1000);

            action3[0] = setTimeout(function(){
                $(btnSlide1[0]).addClass($(btnSlide1)[0].data('appear') + ' visible-true');
            },1800);
        });


        $('#slick-theme-banner').slick({
            slidesToShow: 1,
            slidesToScroll: 1,
            fade: true,
            dots: false,
            appendDots: $('.wrap-slick1-dots'),
            dotsClass:'slick1-dots',
            infinite: true,
            autoplay: true,
            autoplaySpeed: 6000,
            arrows: true,
        });

        $('#slick-theme-banner').on('afterChange', function(event, slick, currentSlide){
            for(var i=0; i<itemSlick1.length; i++) {

                clearTimeout(action1[i]);
                clearTimeout(action2[i]);
                clearTimeout(action3[i]);


                $(cap1Slide1[i]).removeClass($(cap1Slide1[i]).data('appear') + ' visible-true');
                $(cap2Slide1[i]).removeClass($(cap2Slide1[i]).data('appear') + ' visible-true');
                $(btnSlide1[i]).removeClass($(btnSlide1[i]).data('appear') + ' visible-true');

            }

            action1[currentSlide] = setTimeout(function(){
                $(cap1Slide1[currentSlide]).addClass($(cap1Slide1[currentSlide]).data('appear') + ' visible-true');
            },200);

            action2[currentSlide] = setTimeout(function(){
                $(cap2Slide1[currentSlide]).addClass($(cap2Slide1[currentSlide]).data('appear') + ' visible-true');
            },1000);

            action3[currentSlide] = setTimeout(function(){
                $(btnSlide1[currentSlide]).addClass($(btnSlide1)[currentSlide].data('appear') + ' visible-true');
            },1800);
        });

    })

</script>
@endpush