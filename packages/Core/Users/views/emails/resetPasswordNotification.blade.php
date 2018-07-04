Dear {{$user->name}}, <br/>
We have received a request from you to reset your password.
<br/><br/>
Please click on this link-<a href="{{route('user.showResetPasswordFrom', $validationToken->token)}}">{{route('user.showResetPasswordFrom', $validationToken->token)}}</a> to reset your password.