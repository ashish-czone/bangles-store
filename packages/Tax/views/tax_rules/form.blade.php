@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-body">
            <h3>{{isset($model)?'Edit':'Add'}} Tax Rules</h3>

            {!! BsForm::open(['url' => isset($model)?'/admin/tax/tax_rules/update/'.$model->id:'/admin/tax/tax_rules/save',
            'model' => isset($model)?$model:null,
            'method'=> 'POST'

            ]) !!}

            {!! BsForm::select('tax_class_id', 'Tax Class', $taxClasses->pluck('title', 'id'), null, ['placeholder' => 'Select']) !!}

            {!! BsForm::text('title') !!}
            {!! BsForm::number('rate', 'Rate', null, ['suffix' => BsForm::addonText('%')]) !!}

            {!! BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>
@endsection