

function confirmationPromise() {
    return new Promise(function(resolve, reject) {
        // do a thing, possibly async, then…
        let html = $(`<div id="confirmation-popup" class="ui-modal-wrapper">
            <div class="ui-modal-background"></div>
            <div class="ui-modal-contents">
                <div class="ui-modal">
                    <div class="ui-modal-header">
                        <div class="ui-modal-header-title">Confirmation</div>
                        <div><a id="close-button" class="fa fa-close" href="javascript:void(0)"></a></div>
                    </div>
                    <div class="ui-modal-body" style="height:200px">
                        Are you sure?
                </div>
                <div class="ui-modal-footer">
                    <button id="cancel-button" class="btn btn-default" type="button">No</button>
                    <button id="yes-button" class="btn btn-primary" type="button">Yes</button>
                </div>
    
            </div>
        </div>
    </div>`);
        html.find('#yes-button').on('click', function () {
            $('#confirmation-popup').remove();
            resolve();
        });
        html.find('#close-button, #cancel-button').on('click', function () {
            $('#confirmation-popup').remove();
            reject();
        });
        $('body').append(html);

    });
}



$(function () {

    /**
     * Enable bootstrap tooltip and popovers
     */
    $('[data-toggle=tooltip]').bstooltip();

    $("[data-toggle=popover]").popover();

    $('a.delete-link').click(function () {

        var ele = $(this);
        var href = $(this).attr('href');
        confirmationPromise().then(function () {
            ele.addClass('loader');
            $.post(href)
                .done(function (data) {
                    window.location.reload();
                })
                .fail(function () {
                    //show error
                })
                .always(function () {
                    ele.removeClass('loader');
                })
        });
        return false;
    })
})

var csrf_token = $('meta[name="csrf-token"]').attr('content');
$.ajaxSetup({ headers: { 'X-CSRF-TOKEN': csrf_token } });



$( document ).ajaxError(function( event, request, settings ) {
    console.log(event, request, settings)
    if(request.status==401)
    {
        window.location.href = request.responseJSON.redirect_url;
    }
});