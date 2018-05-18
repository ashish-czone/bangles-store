<h6 class="general-title contact-footer-title">Newsletter</h6>
<div id="widget-newsletter">
    <div class="container">
        <div class="newsletter col-md-24">
            <form action="{{route('newsletters.subscribe')}}" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" target="_blank" onsubmit="submitSubscribeForm(event, this, 'success-message', 'failure-message')">
                {{-- on submit method is written in include.js which is globaly included --}}
                <input type="hidden" name="_token" value="{{csrf_token()}}">
                <div class="text-success hidden" id="success-message">Thank you for subscribing.</div>
                <div class="text-danger hidden" id="failure-message"></div>
                <span class="news-desc">We promise only send the good things</span>
                <div class="group_input">
                    <input class="form-control" required type="email" placeholder="Your Email Address" name="email" id="email-input">
                    <div class="unpadding-top"><button class="btn btn-1" type="submit"><i class="fa fa-paper-plane"></i></button></div>
                </div>
            </form>
        </div>
    </div>
</div>

