@push('script')
<script>
    $(function($) {
        var ele = $('#{{$id}}');

        ele.find('.text').click(function(){
            ele.find('.text').hide();
            ele.find('.select-wrapper').show();
        })
        ele.find('.select-wrapper .cancel-btn').click(function(){
            ele.find('.text').show();
            ele.find('.select-wrapper').hide();
        })
        ele.find('.select-wrapper .ok-btn').click(function(){
            $.post(ele.find('select').data('url'), ele.find('select').serialize(), function (data) {
                ele.find('.text').html(ele.find('select option:selected').html());
                ele.find('.text').show();
                ele.find('.select-wrapper').hide();
            })
        })
    })
</script>
@endpush