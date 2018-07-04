@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-5 center-block-1">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3>Update Account Information</h3>
                </div>
                <div class="panel-body">
                    {!! \BsForm::open(['route' => 'DummyUserType.update', 'model' => Auth::user()]) !!}
                    {!! \BsForm::text('name', 'Name') !!}
                    {!! \BsForm::text('registration[email]', 'Email') !!}
                    {!! BsForm::hidden('registration['.Auth::user()->registration->getKeyName().']', Auth::user()->registration->getKey()) !!}
                    {!! \BsForm::password('registration[current_password]', 'Current Password') !!}
                    {!! \BsForm::password('registration[password]', 'Password') !!}
                    {!! \BsForm::password('registration[password_confirmation]', 'Confirm Password') !!}

                    {{--{!! BsForm::checkbox('subscribe', 'I am happy to receive newsletters.', 1, Auth::user()->newsletterSubscriber && Auth::user()->newsletterSubscriber->status==\Czone\Core\Newsletters\Models\NewsletterSubscriber::STATUS_SUBSCRIBED?true:false) !!}--}}
                    {!! \BsForm::submit('Submit') !!}

                    {!! \BsForm::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script>


    </script>
@endpush