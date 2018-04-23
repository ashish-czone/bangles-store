<div class="home-slider-wrapper clearfix">
    <div class="camera_wrap" id="home-slider">
        @foreach($banners as $banner)
        <div data-src="{{asset(theme_url('images/demo_1920x900.png'))}}">
            <div class="camera_caption camera_title_1 fadeIn">
                <a href="{{url($banner->link?$banner->link:'/#')}}" style="color:#010101;">{{$banner->top_text}}</a>
            </div>
            <div class="camera_caption camera_caption_1 fadeIn" style="color: rgb(1, 1, 1);">
                {{$banner->center_text}}
            </div>
            <div class="camera_caption camera_image-caption_1 moveFromLeft">
                <img src="{{asset(theme_url('images/demo_734x90.png'))}}" alt="image_caption">
            </div>
            <div class="camera_cta_1">
                <a href="{{url($banner->link?$banner->link:'/#')}}" class="btn">{{$banner->link_text}}</a>
            </div>
        </div>
        @endforeach
    </div>
</div>

@push('script')

@endpush