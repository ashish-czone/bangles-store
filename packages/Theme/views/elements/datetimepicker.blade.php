@push('script')
    <script>
        $(function () {
            $('#{{$id}}').datetimepicker({
                dateFormat: "yy-mm-dd",
                timeFormat: 'H:m:s'
            })
        })
    </script>
@endpush