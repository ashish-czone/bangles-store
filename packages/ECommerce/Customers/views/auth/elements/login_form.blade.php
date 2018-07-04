{!! \BsForm::open(['route' => 'customer.postLogin']) !!}
{!! $slot !!}
{!! \BsForm::text('email') !!}
{!! \BsForm::password('password') !!}
{!! \BsForm::submit('Submit') !!}

{!! \BsForm::close() !!}
