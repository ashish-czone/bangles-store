Dear {{$user->name}}, <br/>
You have successfully registered on {{config('app.name')}}

@if(config('users.email_validation'))
        <br/><br/>
        Please activate your account by clicking on this link-<a href="{{route('customer.selfActivate', $validationToken->token)}}">{{route('customer.selfActivate', $validationToken->token)}}</a>
@endif