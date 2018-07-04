<div class="grid-results m-t-30">
    <div>
        <div class="grid-results-header">
            <div class="pager">{{$records->links()}}</div>
            <div>
                @if(isset($addLink))
                    {{$addLink}}
                @endif
            </div>

        </div>
        <div>
            <table class="table table-md table-striped table-hover table-responsive-sm table-bordered">
                <thead>
                <tr>
                    @foreach($headings as $key => $heading)
                        @php
                            $title = is_array($heading)? $key: $heading;
                            $sortColumn = is_array($heading)? (isset($heading['sortBy'])? $heading['sortBy']:$key): $heading;
                            if(\Request::input('sortBy', 'id') == $sortColumn){
                                $sortDir = \Request::input('sortDir', 'DESC') == 'DESC'?'ASC': 'DESC';
                            }else{
                                $sortDir = \Request::input('sortDir');
                            }

                        @endphp
                        <th>
                            @if(is_array($heading) && isset($heading['sorting']) &&  $heading['sorting']=== false)
                                {{\Illuminate\Support\Str::title($title)}}
                            @else
                                <a href="{{url_merge(['sortBy' => $sortColumn, 'sortDir' => $sortDir])}}">
                                    @if(\Request::input('sortBy', 'id') == $sortColumn)
                                        <i class="fa {{$sortDir=='ASC'?'fa-arrow-down':'fa-arrow-up'}}"></i>
                                    @endif
                                    {{\Illuminate\Support\Str::title($title)}}</a>
                            @endif
                        </th>
                    @endforeach
                    @if(isset($actions))
                        <th></th>
                    @endif
                </tr>
                </thead>
                <tbody id="{{isset($tbodyAttrs)&&isset($tbodyAttrs['id'])?$tbodyAttrs['id']:''}}" class="{{isset($tbodyAttrs)&&isset($tbodyAttrs['class'])?$tbodyAttrs['class']:''}}" >
                @if(!$records->isEmpty())
                    @foreach($records as $record)
                        @php
                            $trClass='';
                            $trId='';
                        @endphp
                        @if(isset($trAttrs)&&is_callable($trAttrs))
                            @php
                                $afterCall = $trAttrs($record);
                                if(is_array($afterCall) && isset($afterCall['class']))
                                {
                                    $trClass = $afterCall['class'];
                                }
                                if(is_array($afterCall) && isset($afterCall['id']))
                                {
                                    $trId = $afterCall['id'];
                                }
                            @endphp
                        @else
                        @endif

                        <tr id="{{$trId}}" class="{{$trClass}}">
                            @foreach($headings as $key => $heading)
                                <td>
                                    @if(isset($heading['render']) && is_callable($heading['render']))
                                        {!! $heading['render']($record) !!}
                                    @elseif(is_array($heading))
                                        {{$record->$key}}
                                    @else
                                        {{$record->$heading}}
                                    @endif
                                </td>
                            @endforeach
                            @if(isset($actions) && is_callable($actions))
                                @php
                                    $actionlinks = $actions($record);
                                @endphp
                            @endif
                            @if(isset($actionlinks) && is_array($actionlinks))
                                <td>
                                    @foreach($actionlinks as $key => $actionlink)
                                        {{$actionlink}}
                                    @endforeach
                                </td>
                            @endif
                        </tr>
                    @endforeach
                @endif
                </tbody>
            </table>
        </div>
        <div>
            <div>{{$records->links()}}</div>
        </div>
    </div>


</div>

@push('style')
<style>
    .grid-results-header{
        margin-bottom: 15px;
        display: flex;
    }
    .grid-results .table .btn{
        padding: 0 0.75rem;
    }
</style>
@endpush