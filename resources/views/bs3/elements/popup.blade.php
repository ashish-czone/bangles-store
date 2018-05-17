<div class="newsletter-popup" style="display: none;">
    <form action="{{route('newsletters.subscribe')}}" method="post" id="mc-embedded-subscribe-form-form" name="mc-embedded-subscribe-form-form" target="_blank" onsubmit="submitSubscribeForm(event, this, 'success-message-message', 'failure-message-message')">
        {{-- on submit method is written in include.js which is globaly included --}}
        <input type="hidden" name="_token" value="{{csrf_token()}}">

        <h4>-50% Deal</h4>
        <p class="tagline">
            subscribe for newsletter and get the item for 50% off
        </p>
        <div class="group_input">
            <input class="form-control" required type="email" name="email" placeholder="YOUR EMAIL">
            <button class="btn" type="submit"><i class="fa fa-paper-plane"></i></button>
        </div>
        <div class="text-success hidden" id="success-message-message">Thank you for subscribing.</div>
        <div class="text-danger hidden" id="failure-message-message"></div>
    </form>
    <div id="popup-hide">
        <input type="checkbox" id="mc-popup-hide" value="1" checked="checked"><label for="mc-popup-hide">Never show this message again</label>
    </div>
</div>
