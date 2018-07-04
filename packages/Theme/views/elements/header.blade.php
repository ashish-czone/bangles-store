@section('header')
    <div class="header fixed-top">
        <div class="header-left">
            <a id="site-title" href="{{route('home')}}" title="Jewelry - HTML Template theme">
                <img class="img-responsive site-logo"
                     @if(isset($logo) && !$logo->isEmpty())
                     src="{{$logo->first()->file}}"
                     @endif
                     alt="{{config('app.name')}}">
            </a>
        </div>

        <div id="main-menu">
            <div class="mobile-menu-icon">
                <i class="fa fa-bars"></i>
            </div>
            <div class="desktop-menu">
                {!! \Czone\Theme\Themes\ThemeHelper::themePosition('top_menu') !!}
            </div>

        </div>
    </div>
@endsection
@push('style')
    <style>
        .fixed-top{
            position: fixed;
        }

        .header{
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 100000;
            width: 100%;
            transition:all .5s;
            height: 80px;
        }

        .header.scrolled{
            height:50px;
            background-color: white;
        }

        .site-logo{
            max-height: 80px;
        }

        .header.scrolled .site-logo{
            max-height: 33px;
        }

        .header-left{
            flex: 1;
        }

        .desktop-menu{
            display: none;
            color: white;
        }


        @media screen and (min-width: 992px){
            .mobile-menu-icon{
                display: none;
            }
            .desktop-menu{
                display: flex;
            }
        }
    </style>
@endpush
@push('script')
    <script>
        function openMobileMenu() {
            $('mobile-menu-icon').click(function () {

            });
        }

        function scrollMenu() {
            var t = 50, header = $(".header");
            $(window).scrollTop() > t ? $("nav").addClass("scrolled"): '';
            $(window).on("scroll", function() {
                $(window).scrollTop() > t ? header.addClass("scrolled") : header.removeClass("scrolled")
            })
        }
        scrollMenu();
    </script>
@endpush