<div class="show-filters clearfix">
    @foreach(array_merge(['price_range'], $attributes->pluck('title')->toArray()) as $filter)
    <ul class="filter-type pull-left">
        @if(Request::input($filter))
            <li class="filter-type-label">{{studly_case($filter)}}: </li>

        @foreach(Request::input($filter) as $value)
        <li class="pull-left filter-value" onclick="clearFilter('{{$filter}}[]', '{{$value}}')">
            <span>{{$value}}</span>
            <i class="fa fa-remove"></i>
        </li>
        @endforeach
        @endif
    </ul>
    @endforeach
</div>
@push('script')
<script>
    function clearFilter(name, value) {
        $('input[name=\''+name+'\'][value=\''+value+'\']').attr('checked', false);
        $('#form-filters').submit();
    }
</script>
@endpush