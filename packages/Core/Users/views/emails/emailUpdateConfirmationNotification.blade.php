Dear {{$user->name}}, <br/>
Your email has been successfully changed on {{config('app.name')}}
<br/><br/>
Please verify it by clicking on this link-<a href="{{route('user.selfActivate', $validationToken->token)}}">{{route('user.selfActivate', ['token' => $validationToken->token, 'purpose' =>  $validationToken->purpose])}}</a>