{!! \BsForm::open(['route' => 'user.postLogin']) !!}
{!! $slot !!}
{!! \BsForm::text('email') !!}
{!! \BsForm::password('password') !!}
{!! \BsForm::submit('Submit') !!}

{!! \BsForm::close() !!}
