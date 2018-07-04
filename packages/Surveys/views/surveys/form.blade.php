@extends('layouts.app')
@section('content')
<div class="panel panel-default">
    <div class="panel-body">
        <h1>{{!isset($model)?'Add':'Edit'}} Survey</h1>
        {!! BsForm::open([
        'id' => 'questionForm',
        'url' => (isset($model)?'/admin/surveys/surveys/update/'.$model->getKey():'/admin/surveys/surveys/save'),
        'method' => 'POST',
        'model' => isset($model)?$model:null,
        /*'v-on:submit.prevent' => 'onSubmit()'*/
        ]) !!}
        <div>

            {!! BsForm::text('title') !!}

        </div>

        {!! BsForm::submit('Submit') !!}
        {!! BsForm::close() !!}
    </div>
</div>
@endsection
@push('script')
    <script>

    </script>
@endpush