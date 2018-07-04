<div class="panel panel-default">
    <div class="panel-body">
        {!! BsForm::open(['url' => $url, 'class' => 'form-inline', 'model' => \Request::all()]) !!}
        @if(isset($keyword) && $keyword)
        {!! BsForm::text('keyword', 'Keyword', \Request::input('keyword')) !!}
        @endif
        @foreach($schema as $column => $property)
            @php
                if(isset($property['name'])){
                    $name = '['.$property['name'].']';
                }elseif(stripos($column, '.') === false){
                    $name = '['.$column.']';
                }else{
                    $parts = explode('.', $column);
                    $name = '['.$parts[0].']['.$parts[1].']';
                }
                $label = isset($property['label'])?$property['label']:$column;
            @endphp
            @if($property['ui:widget'] == 'select')
                @php
                    $options = isset($property['options'])?$property['options']:['placeholder' => '--'.$label.'--'];
                @endphp
                    {!! BsForm::select('filters'.$name.'', $label, $property['list'], null, $options) !!}
                @elseif($property['ui:widget'] == 'range')
                    @php
                        $type = isset($property['type'])?$property['type']:'text';
                        $options = isset($property['options'])?$property['options']:[];
                        $options['type'] = $type;
                @endphp
                {!! BsForm::range('filters'.$name.'', $label, null, $options)!!}

            @else
                {!! BsForm::input($property['ui:widget'], 'filters'.$name.'', $label, null, isset($property['options'])?$property['options']:[]) !!}
            @endif
        @endforeach
        <input type="hidden" name="page" value="1">
        {!! BsForm::submit('Search') !!}
        {!! BsForm::close() !!}
    </div>
</div>
