Dear {{$user->name}}, You have received a new message from {{$message->user->name}}<br/>

Please click or copy and paste the URL below into your web browser to see the message:<br/>

<a href="{{config('app.url')}}/list-messages/{{$message->thread_id}}">{{config('app.url')}}/list-messages/{{$message->thread_id}}</a>