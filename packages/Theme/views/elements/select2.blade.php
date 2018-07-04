@push('script')
<script>
    $(function () {
        $('#{{$id}}').select2(@json($select2Attributes));
    })
</script>
@endpush