<footer id="footer">
    <div id="footer-content">

       @include('newsletters::elements.subscription_form')

        <div class="footer-content footer-content-top clearfix">
            <div class="container">
                <div class="footer-link-list col-md-6">
                    <div class="group">
                        <h5 class="general-title">About Us</h5>
                        <ul class="list-unstyled list-styled">
                            <li class="list-unstyled">
                                <a href="./account.html">Store Locations</a>
                            </li>
                            <li class="list-unstyled">
                                <a href="./account.html">Whosesalers</a>
                            </li>
                            <li class="list-unstyled">
                                <a href="./account.html">Map Site</a>
                            </li>
                            <li class="list-unstyled">
                                <a href="{{route('contactUsForm.view')}}">Contact Us</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="footer-link-list col-md-6">
                    <div class="group">
                        <h5 class="general-title">Information</h5>
                        <ul class="list-unstyled list-styled">
                            <li class="list-unstyled">
                                <a href="./account.html">Help &amp; FAQs</a>
                            </li>
                            <li class="list-unstyled">
                                <a href="./account.html">Advance Search</a>
                            </li>
                            <li class="list-unstyled">
                                <a href="./account.html">Gift Cards</a>
                            </li>
                            <li class="list-unstyled">
                                <a href="./account.html">Shop By Brands</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="footer-link-list col-md-6">
                    <div class="group">
                        <h5 class="general-title">Account</h5>
                        <ul class="list-unstyled list-styled">
                            <li class="list-unstyled">
                                <a href="./account.html">Preferences</a>
                            </li>
                            <li class="list-unstyled">
                                <a href="./account.html">Order History</a>
                            </li>
                            <li class="list-unstyled">
                                <a href="./account.html">Cart Page</a>
                            </li>
                            <li class="list-unstyled">
                                <a href="./account.html">Sign In</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="footer-link-list col-md-6">
                    <div class="group">
                        <h5 class="general-title">Customer</h5>
                        <ul class="list-unstyled list-styled">
                            <li class="list-unstyled">
                                <a href="./search.html">Search Advanced</a>
                            </li>
                            <li class="list-unstyled">
                                <a href="#">Return Policy</a>
                            </li>
                            <li class="list-unstyled">
                                <a href="#">Privacy Policy</a>
                            </li>
                            <li class="list-unstyled">
                                <a href="#">Help &amp; Contact</a>
                            </li>
                        </ul>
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