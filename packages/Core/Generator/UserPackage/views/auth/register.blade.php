@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-5 center-block-1">
            <div class="panel panel-default">

                <div class="panel-heading"><h3>Register</h3></div>
                <div class="panel-body">
                    @component('DummyTableName::auth.elements.register_form')
                    @endcomponent

                <div><a href="{{route('DummyUserType.login')}}">Already have an account? Login here</a></div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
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
@endsection
