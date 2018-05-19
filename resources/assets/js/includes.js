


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

$(function ($) {
    $('.autocomplete').each(function () {
        var options = $(this).data();
        if(options['response']){
            options.response = window[options['response']];
        }
        let ac = $(this).autocomplete(options);
        if(options['renderItem']){
            ac.data("ui-autocomplete")._renderItem = window[options['renderItem']];
        }


    })
})

function setLocation(url) {
    window.location.href = url;
}


// below code is getting used by subscribe form in popup and everywhere subscribe form is there
function submitSubscribeForm(evt, form, successId, failureId) {
    $('#'+failureId).text('')
    $('#'+successId).addClass('hidden')

    $.post($(form).attr('action'), $(form).serialize(), function (data) {
        $(form).find('#'+successId).removeClass('hidden');
    }).fail(function(error){

        //console.log(error)
        if(error.status===422)
        {
            $('#'+failureId)
                .removeClass('hidden')
                .text(JSON.parse(error.responseText).errors.email[0])
        }

    })
    evt.preventDefault();
}