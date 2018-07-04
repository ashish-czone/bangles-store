@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-5 center-block-1">
            <div class="panel panel-default">
                <div class="panel-heading"><h3>Login</h3></div>
                {{session('message')}}
                <div class="panel-body">
                    @component('DummyTableName::auth.elements.login_form')
                    @endcomponent

                    <div><a href="{{route('DummyUserType.register')}}">Not registered yet? Register now</a></div>

                    <div><a href="{{route('DummyUserType.forgotPasswordForm')}}">Forgot Password?</a></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
<script>
   /* var submitForm = (evt) => {
        evt.preventDefault();
        axios.post(evt.target.action, $(evt.target).serialize())
            .then(function (response) {
                console.log(response);
            })
            .catch(function (error) {
                console.log(error);
            });
    }*/

</script>
@endpush