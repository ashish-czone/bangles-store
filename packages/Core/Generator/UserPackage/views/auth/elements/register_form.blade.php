{!! \BsForm::open(['route' => 'DummyUserType.postRegister', 'onsubmit' => 'javascript:submitForm(event)']) !!}
{!! $slot !!}
{!! \BsForm::text('name', 'Name') !!}
{!! \BsForm::text('registration[email]', 'Email') !!}
{!! \BsForm::password('registration[password]', 'Password') !!}
{!! \BsForm::password('registration[password_confirmation]', 'Confirm Password') !!}
{{--{!! BsForm::checkbox('subscribe', 'I am happy to receive newsletters.', 1, true) !!}--}}
{!! \BsForm::submit('Submit') !!}

{!! \BsForm::close() !!}