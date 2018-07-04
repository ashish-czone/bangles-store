@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-heading"><h3>Theme Pages</h3></div>
        <div class="panel-body">
            {!! \BsForm::open(['method' => 'POST', 'route' => ['files.save', 'file'=>Request::input('file')]]) !!}
            <div class="row">
                <div class="col-md-4" style="overflow: scroll; max-height: 650px">
                   {!! \Czone\Cms\CmsHelper::getBladeTree() !!}
                </div>
                <div class="col-md-8">
                    <h4>{{Request::input('file') ?File::name(Request::input('file')):''}}</h4>
                    {!! \BsForm::textarea('content', NULL, Request::input('file') ? File::get(Request::input('file')) : NULL, ['id' => 'page-description', 'rows'=>20]) !!}
                    <hr/>
                    {!! \BsForm::submit('Submit') !!}
                </div>
            </div>
            {!! \BsForm::close() !!}
        </div>
    </div>
@endsection
