function onConfirmation_confirmAction(callback) {
    callback();
    $('#confirmation-popup').remove();
}
function onConfirmation(callback) {

    let html = `<div id="confirmation-popup" class="ui-modal-wrapper">
        <div class="ui-modal-background"></div>
        <div class="ui-modal-contents">
            <div class="ui-modal">
                <div class="ui-modal-header">
                    <div class="ui-modal-header-title">Confirmation</div>
                    <div><a class="fa fa-close" href="javascript:void(0)" onclick="$('#confirmation-popup').remove();"></a></div>
                </div>
                <div class="ui-modal-body" style="height:200px">
                    Are you sure?
            </div>
            <div class="ui-modal-footer">
                <button class="btn btn-default" type="button" onclick="$('#confirmation-popup').remove();">No</button>
                <button class="btn btn-primary" type="button" onclick="onConfirmation_confirmAction(${callback})">Yes</button>
            </div>

        </div>
    </div>
</div>`;
    $('body').append(html);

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