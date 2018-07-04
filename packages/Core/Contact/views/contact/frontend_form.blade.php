@extends('layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-5 center-block-1">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <h3>Contact Us</h3>
                </div>
                <div class="panel-body">
                    <div>

                        {!! BsForm::open(['route' => 'contactUsForm.post',
                        'method'=> 'POST',
                        ]) !!}

                        {!! BsForm::text('name') !!}
                        {!! BsForm::text('email') !!}
                        {!! BsForm::text('phone', 'Phone') !!}
                        {!! BsForm::select('purpose', 'Purpose', $purposes) !!}

                        {!! BsForm::textarea('body', 'Body', null, ['id'  =>  'contact-us-editor']) !!}


                        {!! BsForm::submit('Submit') !!}
                        {!! BsForm::close() !!}
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
<script type="text/javascript" src="http://maps.google.com/maps/api/js?{{config('google.map_api_key')?'key='.config('google.map_api_key'):NULL}}&sensor=true"></script>