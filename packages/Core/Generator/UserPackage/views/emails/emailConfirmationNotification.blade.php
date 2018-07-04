Dear {{$user->name}}, <br/>
You have successfully registered on {{config('app.name')}}
<br/><br/>
Please activate your account by clicking on this link-<a href="{{route('DummyUserType.selfActivate', $validationToken->token)}}">{{route('DummyUserType.selfActivate', $validationToken->token)}}</a>