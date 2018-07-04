@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h3>{{isset($model)?'Edit':'Add'}} Tax Class</h3>

            {!! BsForm::open(['url' => isset($model)?'/admin/tax/tax_classes/update/'.$model->id:'/admin/tax/tax_classes/save',
            'model' => isset($model)?$model:null,
            'method'=> 'POST'

            ]) !!}

            {!! BsForm::text('title') !!}
            {!! BsForm::text('hsn_code', 'HSN Code') !!}

            {!! BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>
@endsection