@extends('layouts.app')
@section('content')
    <h1>{{!isset($model)?'Add':'Edit'}} Newsletter Subscriber</h1>
    <div class="panel panel-default">
        <div class="panel-body">
            {!! BsForm::open([
                'url' => (isset($model)?'/admin/newsletters/newsletter_subscribers/update/'.$model->getKey():'/admin/newsletters/newsletter_subscribers/save'),
                'method' => 'POST',
                'model' => isset($model)?$model:\Request::old(),
            ]) !!}
            {!! BsForm::text('email') !!}

            {!! BsForm::select('status', 'Status', \Czone\Core\Newsletters\Models\NewsletterSubscriber::getStatusOptions(), null, []) !!}

            {!! BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>
@endsection