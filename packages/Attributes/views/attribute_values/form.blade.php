@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h1>{{!isset($model)?'Add':'Edit'}} Attribute Value</h1>
            {!! BsForm::open([
            'url' => (isset($model)?'/admin/attributes/attribute_values/update/'.$model->getKey():'/admin/attributes/attribute_values/save'),
            'method' => 'POST',
            'model' => isset($model)?$model:null
            ]) !!}
            {!! BsForm::text('title') !!}
            {!! BsForm::select('attribute_id', 'Attribute', $attributes) !!}
            {!! BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>
@endsection