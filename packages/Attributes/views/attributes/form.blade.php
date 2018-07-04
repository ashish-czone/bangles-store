@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body" id="attribute-form">
            <h1>{{!isset($model)?'Add':'Edit'}} Attribute</h1>
            {!! BsForm::open([
            'url' => (isset($model)?'/admin/attributes/attributes/update/'.$model->getKey():'/admin/attributes/attributes/save'),
            'method' => 'POST',
            'model' => isset($model)?$model:null
            ]) !!}
            {!! BsForm::text('title') !!}
            <div>
                <div class="form-group">
                    <label>Values</label>

                <template v-for="(value, index) in values">
                    {!! BsForm::text(null, null, null, [':name' => "'attributeValues['+index+'][title]'", 'v-model' => 'value.title', 'required' => true, 'suffix' => BsForm::addonButton('X', ['v-on:click' => "deleteRow(index)"])]) !!}
                    {!! BsForm::hidden(null, null, [':name' => "'attributeValues['+index+'][id]'", 'v-model' => 'value.id']) !!}
                </template>
                </div>
                {!! BsForm::button('Add', ['v-on:click' => 'addRow()', 'class' => 'btn btn-default']) !!}
            </div>
            {!! BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>
@endsection
@push('script')
<script>
    new Vue({
        el: '#attribute-form',
        data: {
            values: @json(old('attributeValues', isset($model)?$model->attributeValues:[]))
        },
        methods: {
            addRow: function () {
                this.values.push([]);
            },
            deleteRow: function (index) {
                this.values.splice(index, 1);
            }
        }
    })
</script>
@endpush