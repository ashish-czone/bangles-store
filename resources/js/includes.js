var csrf_token = $('meta[name="csrf-token"]').attr('content');
$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrf_token } });



$( document ).ajaxError(function( event, request, settings ) {
    console.log(event, request, settings)
    if(request.status==401 && request.responseJSON)
    {
        window.location.href = request.responseJSON.redirect_url;
    }
});

toastr.options.positionClass = 'toast-bottom-right';

