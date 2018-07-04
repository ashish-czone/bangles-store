<form class="subscription-form" method="POST" action="{{route('newsletters.subscribe')}}" onsubmit="submitSubscribeForm(event, this)">
    <div class="text-success hidden" id="success-message">Thank you for subscribing.</div>
    <div class="text-danger hidden" id="failure-message"></div>
    <div class="effect1 w-size9">
        <input class="s-text7 bg6 w-full p-b-5" type="text" name="email" placeholder="email@example.com">

        <span id="subscribe-erorr-text" class="effect1-line"></span>
    </div>

    <div class="w-size2 p-t-20">
        <!-- Button -->
        <button type="submit" class="flex-c-m size2 bg4 bo-rad-23 hov1 m-text3 trans-0-4">
        </button>
    </div>
</form>
@push('script')
<script>
    function submitSubscribeForm(evt, form) {
        $('.failure-message').text('')
        $.post($(form).attr('action'), $(form).serialize(), function (data) {
            $(form).find('.success-message').removeClass('hidden');
        }).fail(function(error){

            //console.log(error)
            if(error.status===422)
            {
                $(form).find('.failure-message')
                        .removeClass('hidden')
                        .text(JSON.parse(error.responseText).errors.email[0])
            }

        })
        evt.preventDefault();
    }

    //# sourceURL = newsletterForm.js
</script>
@endpush