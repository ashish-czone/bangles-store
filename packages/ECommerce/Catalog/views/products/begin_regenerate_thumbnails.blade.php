@extends('layouts.app')
@section('content')
    <h1>Regenerate Thumbnails</h1>
    <div class="panel panel-default">
        <div class="panel-body">
            {!! BsForm::open([
                'url' => ('/admin/catalog/products/regenerate_thumbnails'),
                'method' => 'POST'
            ]) !!}

            <h4>Are you sure to regenerate thumbnails</h4>
            <p class="text-warning">It will delete images for products and regenerate them as per current config settings</p>
            {!! BsForm::text('slug') !!}
            {!! BsForm::submit('Confirm') !!}
            {!! BsForm::close() !!}
        </div>
    </div>
@endsection