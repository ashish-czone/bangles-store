Dear {{$user->name}}, <br/>
You have successfully registered on {{config('app.name')}}
<br/><br/>
Please activate your account by clicking on this link-<a href="{{route('user.selfActivate', $validationToken->token)}}">{{route('user.selfActivate', $validationToken->token)}}</a>