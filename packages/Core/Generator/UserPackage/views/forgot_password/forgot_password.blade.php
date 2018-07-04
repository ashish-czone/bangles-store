@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-5 center-block-1">
            <div class="panel panel-default">
                <div class="panel-heading"><h3>Forgot Password</h3></div>
                {{session('message')}}
                <div class="panel-body">
        {!! \BsForm::open(['route' => 'DummyUserType.forgotPassword']) !!}

                    {!! \BsForm::text('email', ['html' => 'Enter Your Email <span class="required">*</span>']) !!}
                    {!! \BsForm::submit('Submit') !!}

        {!! \BsForm::close() !!}

                    <div><a href="{{route('DummyUserType.login')}}">Already have an account? Login here</a></div>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
    var submitForm = (evt) => {
        evt.preventDefault();
        //console.log('working perfect!');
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