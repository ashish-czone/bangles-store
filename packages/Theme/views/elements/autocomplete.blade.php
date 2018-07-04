@push('script')
<script>
    $(function($) {
        var ele = $('#{{$id}}');
        var options = ele.data();
        if(options['response']){
            options.response = window[options['response']];
        }
        let ac = ele.autocomplete(options);
        if(options['renderItem']){
            ac.data("ui-autocomplete")._renderItem = window[options['renderItem']];
        }
    })
</script>
@endpush