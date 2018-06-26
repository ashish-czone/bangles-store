<h6 class="general-title contact-footer-title">Subscription</h6>
<div id="widget-newsletter">
    <div class="container">
        <div class="newsletter col-md-24">
            <form action="{{route('newsletters.subscribe')}}" method="post" id="mc-embedded-subscribe-form" name="mc-embedded-subscribe-form" target="_blank" onsubmit="submitSubscribeForm(event, this, 'success-message', 'failure-message')">
                {{-- on submit method is written in include.js which is globaly included --}}
                <input type="hidden" name="_token" value="{{csrf_token()}}">
                <div class="text-success hidden success-message">Thank you for subscribing.</div>
                <div class="text-danger hidden failure-message"></div>
                <div class="group_input">
                    <input class="form-control" required type="email" placeholder="Your Email Address" name="email" id="email-input">
                    <div class="unpadding-top">
                        <button class="btn btn-1" type="submit"><i class="fa fa-paper-plane"></i><i class="fa fa-spinner fa-spin" style="display: none"></i></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('script')
<script>
    function submitSubscribeForm(evt, form) {
        $(form).find('.failure-message').text('').addClass('hidden')
        $(form).find('.success-message').addClass('hidden');
        var spinner =  $(form).find(':submit > .fa-spinner');

        spinner.show()
        $.post($(form).attr('action'), $(form).serialize(), function (data) {
            $(form).find('.success-message').removeClass('hidden');
            spinner.hide()
        }).fail(function(error){

            //console.log(error)
            if(error.status===422)
            {
                $(form).find('.failure-message')
                        .removeClass('hidden')
                        .text(JSON.parse(error.responseText).errors.email[0])
            }

            spinner.hide()

        })
        evt.preventDefault();
    }

    //# sourceURL=newsletterForm.js
</script>
@endpush