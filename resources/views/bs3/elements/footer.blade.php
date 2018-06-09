<footer id="footer">
    <div id="footer-content">

       @include('newsletters::elements.subscription_form')

        <div class="footer-content footer-content-top clearfix">
            <div class="container">
                <div class="footer-link-list col-md-6">
                    <div class="group">
                        {!! \Czone\Theme\Themes\ThemeHelper::themePosition('footer_menu_1') !!}
                    </div>
                </div>
                <div class="footer-link-list col-md-6">
                    <div class="group">
                        {!! \Czone\Theme\Themes\ThemeHelper::themePosition('footer_menu_2') !!}
                    </div>
                </div>
                <div class="footer-link-list col-md-6">
                    <div class="group">
                        {!! \Czone\Theme\Themes\ThemeHelper::themePosition('footer_menu_3') !!}
                    </div>
                </div>
                <div class="footer-link-list col-md-6">
                    <div class="group">
                        {!! \Czone\Theme\Themes\ThemeHelper::themePosition('footer_menu_4') !!}
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-content footer-content-bottom clearfix">
            <div class="container">
                <div class="copyright col-md-12">
                    © {{date('Y')}} <a href="{{route('home')}}">{{config('app.name')}}</a>. All Rights Reserved.
                </div>
                <div id="widget-payment" class="col-md-12">
                    @component('sales::blocks.payment_methods')
                    @endcomponent
                </div>
            </div>
        </div>
    </div>
</footer>