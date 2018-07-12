@php $options = $widget->options; @endphp
<div class="container">
    @if($widget->title)
        <h6 class="general-title scrollpoint testimonials-animate">{{$widget->title}}</h6>
    @endif

    <div id="home_testimonials_{{$widget->id}}">
    @foreach($testimonials as $testimonial)
        <div class="testimonial text-center">

            @if(isset($options['show_image']) && $options['show_image'])
                @if($testimonial->image)
                    <div class="testimonial-image">
                        <img src="{!! $testimonial->image->file_thumbnails['SMALL'] !!}" alt="{{$testimonial->testimonial_name}}" title="{{$testimonial->testimonial_name}}" class="img-circle rounded-circle">
                    </div>
                @endif
            @endif

            {{--<h3 class="mt-3">Just Perfect!</h3>--}}

            <div class="separator"></div>
            <div class="testimonial-body">
                <blockquote>
                    <p>{{$testimonial->testimonial_text}}</p>
                </blockquote>


                <div class="testimonial-info-1">- {{$testimonial->testimonial_name}}</div>

                {{--<div class="testimonial-info-2">By Company</div>--}}
            </div>
        </div>
    @endforeach
    </div>
</div>

@php
    $options = array_merge([
        'animation' => true,
        'animationType' => 'fadeInDown',

    ]);
    if($options['animation']){
        \Czone\Theme\ThemeHelper::enableCssAnimations();
    }
@endphp



@push('script')
<script>
    @if($options['animationType'])
    $(function () {
        if($('.scrollpoint.testimonials-animate').length){
            var waypoint = new Waypoint({
                element: $('.scrollpoint.testimonials-animate')[0],
                handler: function(direction) {
                    $(this.element).toggleClass('active');
                    $(this.element).toggleClass('animated {{$options['animationType']}}');
                },
                offset:'100%'
            })

        }

        /*$('.testimonial').each(function (index) {
            var waypoint = new Waypoint({
                element: $(this)[0],
                handler: function(direction) {
                    $(this.element).toggleClass('active');
                    $(this.element)
                        .toggleClass('animated {{$options['animationType']}}')
                        .attr('style', 'animation-delay: '+(index/3)+'s');
                    ;
                },
                offset:'100%'
            })
        })*/

    })

    @endif

    $(function () {
        $("#home_testimonials_{{$widget->id}}").owlCarousel({
            navigation : @if(isset($options['navigation']) && $options['navigation']) true @else false @endif,
            pagination: @if(isset($options['pagination']) && $options['pagination']) true @else false @endif,
            autoPlay: @if(isset($options['autoplay']) && $options['autoplay']) true @else false @endif,
            stopOnHover: true,
            items: {{isset($options['items_desktop'])?$options['items_desktop']:4}},
            itemsDesktop : [1199, {{isset($options['items_desktop'])?$options['items_desktop']:4}}],
            itemsDesktopSmall : [979,{{isset($options['items_desktop'])?$options['items_desktop']:4}}],
            itemsTablet: [768,{{isset($options['items_mobile'])?$options['items_mobile']:1}}],
            itemsTabletSmall: [540,{{isset($options['items_mobile'])?$options['items_mobile']:1}}],
            itemsMobile : [360,{{isset($options['items_mobile'])?$options['items_mobile']:1}}],
            scrollPerPage: true,
            navigationText: ['<span class="btooltip" title="Previous"></span>', '<span class="btooltip" title="Next"></span>'],
            afterInit: function(elem){
                if(touch == false){
                    elem.find('.btooltip').tooltip();
                }
            }
        });
    })


    //# sourceURL=testimonial.js
</script>
@endpush