Dear {{$user->name}}, <br/>
Your email has been successfully changed on {{config('app.name')}}
<br/><br/>
Please verify it by clicking on this link-<a href="{{route('DummyUserType.selfActivate', $validationToken->token)}}">{{route('DummyUserType.selfActivate', ['token' => $validationToken->token, 'purpose' =>  $validationToken->purpose])}}</a>