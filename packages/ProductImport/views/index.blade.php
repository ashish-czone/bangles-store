@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-heading">
            CSV Import
        </div>
        <div class="panel-body">
            {!! BsForm::open(['url' =>  '/admin/product_import/import/import', 'method'   =>  'post', 'files' => true]) !!}
            {!! BsForm::file('file', 'Please Select a CSV File') !!}
            {!! BsForm::file('zip', 'Please select images zip file') !!}
            {!! BsForm::hidden('adapter', \Czone\ProductImport\Classes\ShopifyAdapter::ADAPTER) !!}
            {!! BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>
@endsection