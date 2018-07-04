@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-5 center-block-1">
            <div class="panel panel-default">
                <div class="panel-heading"><h3>Reset Password</h3></div>
                <div class="panel-body">
        {!! \BsForm::open(['route' => ['DummyUserType.postResetPassword', $code]]) !!}

                    {!! \BsForm::password('password' , ['html' => 'Password <span class="required">*</span>']) !!}
                    {!! \BsForm::password('password_confirmation', ['html' => 'Confirm Password <span class="required">*</span>']) !!}

        {!! \BsForm::submit('Submit') !!}

        {!! \BsForm::close() !!}
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
<script>
    var submitForm = (evt) => {
        evt.preventDefault();
        axios.post(evt.target.action, $(evt.target).serialize())
            .then(function (response) {
                console.log(response);
            })
            .catch(function (error) {
                console.log(error);
            });
    }

</script>
@endpush