<div class="home-slider-wrapper clearfix">
    <div class="camera_wrap" id="home-slider-widget-{{$widget->id}}">
        @foreach($banners as $banner)
            @if(!$banner->image)
                @continue
            @endif
            <div data-src="{{$banner->image->file}}">
            <div class="camera_caption camera_title_1 fadeIn">
               {!! $banner->top_text !!}
            </div>
            <div class="camera_caption camera_caption_1 fadeIn" style="color: rgb(1, 1, 1);">
                {!! $banner->center_text !!}
            </div>
            @if($banner->link_text)
                <div class="camera_cta_1">
                    <a href="{{url($banner->link?$banner->link:'/#')}}" class="btn">{!! $banner->link_text !!}</a>
                </div>
            @endif
        </div>
        @endforeach
    </div>
</div>

@push('script')
    <script>
        @php $options = $widget->options; @endphp
        $(function(){
            /* Handle main slideshow */
            if($('#home-slider-widget-{{$widget->id}}').length){
                var k;
                if($(window).innerWidth()>=992)
                    k = $(window).innerHeight()+'px';
                else
                if($(window).innerWidth()>=768)
                    k = "40%";
                else
                    k = "40%";

                k = "46%";
                $('#home-slider-widget-{{$widget->id}}').camera({
                    height: k,
                    minHeight: '100px',
                    time:@if(isset($options['slide_interval'])) {{$options['slide_interval']}} @else 2000 @endif,
                    pagination: false,
                    thumbnails: false,
                    autoAdvance: @if(isset($options['autoplay']) && $options['autoplay']) true @else false @endif,
                    playPause: false,
                    fx: 'mosaicRandom'
                });
            }
        })
    </script>
@endpush