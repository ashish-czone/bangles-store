@extends('layouts.app')
@section('content')

            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3>Update Account Information</h3>
                </div>
                <div class="panel-body">
                    {!! \BsForm::open(['route' => 'user.update', 'model' => Auth::user()]) !!}
                    {!! \BsForm::text('name') !!}
                    {!! BsForm::hidden('registration[id]', Auth::user()->registration->getKey()) !!}
                    {!! \BsForm::text('registration[email]', 'Email') !!}
                    {!! \BsForm::password('registration[current_password]', 'Current Password') !!}
                    {!! \BsForm::password('registration[password]', 'Password') !!}
                    {!! \BsForm::password('registration[password_confirmation]', 'Confirm Password') !!}
                    {!! \BsForm::submit('Submit') !!}

                    {!! \BsForm::close() !!}
                </div>
            </div>

@endsection
@push('script')
    <script>


    </script>
@endpush