<footer id="footer">
    <div id="footer-content">

       @include('newsletters::elements.subscription_form')

        <div class="footer-content footer-content-top clearfix">
            <div class="container" style="display: flex;flex-wrap: wrap;">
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
            <div class="container" style="display: flex">
                <div class="copyright col-md-12" style="align-self: flex-end">
                    <div>
                        © {{date('Y')}} <a href="{{route('home')}}">{{config('app.name')}}</a>. All Rights Reserved.
                    </div>
                    <div style="color: rgba(255,255,255,0.8);font-size: 12px">Created by <a style="color: rgba(255,255,255,0.8)" target="_blank" href="http://www.czonetechnologies.com">www.czonetechnologies.com</a></div>
                </div>
                <div id="widget-payment" class="col-md-12">
                    {!! \Czone\Theme\Themes\ThemeHelper::themePosition('bottom_right') !!}
                </div>
            </div>
        </div>
    </div>
</footer>