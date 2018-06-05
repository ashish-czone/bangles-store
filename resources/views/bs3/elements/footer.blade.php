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
                    <ul id="payments" class="list-inline animated">
                        <li class="btooltip tada" data-toggle="tooltip" data-placement="top" title="" data-original-title="Visa"><a href="#" class="icons visa"></a></li>
                        <li class="btooltip tada" data-toggle="tooltip" data-placement="top" title="" data-original-title="Mastercard"><a href="#" class="icons mastercard"></a></li>
                        <li class="btooltip tada" data-toggle="tooltip" data-placement="top" title="" data-original-title="American Express"><a href="#" class="icons amex"></a></li>
                        <li class="btooltip tada" data-toggle="tooltip" data-placement="top" title="" data-original-title="Paypal"><a href="#" class="icons paypal"></a></li>
                        <li class="btooltip tada" data-toggle="tooltip" data-placement="top" title="" data-original-title="Moneybookers"><a href="#;" class="icons moneybookers"></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>