Dear {{$user->name}}, <br/>
We have received a request from you to reset your password.
<br/><br/>
Please click on this link-<a href="{{route('customer.showResetPasswordFrom', $validationToken->token)}}">{{route('customer.showResetPasswordFrom', $validationToken->token)}}</a> to reset your password.