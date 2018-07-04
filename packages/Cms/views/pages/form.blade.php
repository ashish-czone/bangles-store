@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-heading"><h3>{{!isset($model)?'Add':'Edit'}} Page</h3></div>
        <div class="panel-body">
            {!! \BsForm::open(['method' => 'POST', 'url' => !isset($model)?'/admin/cms/pages/save':'/admin/cms/pages/update/'.$model->id, 'onsubmit' => 'javascript:submitForm(event)', 'model'=> isset($model)?$model:null]) !!}
            {!! \BsForm::text('title') !!}
            {!! \BsForm::editor('description', NULL, NULL, ['id' => 'page-description']) !!}
            {!! BsForm::select('status', 'Status',  \Czone\Cms\Models\Page::getStatusOptions()) !!}
            <hr/>
            <h4>Search engine optimization(SEO)</h4>
            {!! BsForm::text('metafields_title', 'Meta Title') !!}
            {!! BsForm::textarea('metafields_description', 'Meta Description') !!}
            {!! \BsForm::submit('Submit') !!}

            {!! \BsForm::close() !!}
        </div>
    </div>
@endsection