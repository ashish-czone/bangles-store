<div class="container">
    <h6 class="general-title">Testimonials</h6>
    <div id="home_testimonials">
    @foreach($testimonials as $testimonial)
        <div class="testimonial text-center">

            @if(isset($options['show_image']) && $options['show_image'])

                <div class="testimonial-image">
                    <img src="{!! $testimonial->image->file_thumbnails['SMALL'] !!}" alt="{{$testimonial->testimonial_name}}" title="{{$testimonial->testimonial_name}}" class="img-circle rounded-circle">
                </div>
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
@push('script')
    <script>
        $("#home_testimonials").owlCarousel({
            navigation : true,
            pagination: false,
            autoPlay: true,
            stopOnHover: true,
            items: 3,
            itemsDesktop : [1199,3],
            itemsDesktopSmall : [979,3],
            itemsTablet: [768,2],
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
    </script>
@endpush