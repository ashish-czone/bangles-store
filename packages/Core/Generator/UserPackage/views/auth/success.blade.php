@extends('layouts.app')
@section('content')
<div class="panel panel-default">
	<div class="panel-heading"><h3>Registration Success</h3></div>
	<div class="panel-body">
		<div class="">
			@if(session()->has('success'))
			<p>You have been successfully registered with us, <br/>We have sent you a link for verification on your registered email please find and click to verify your a/c.</p>
			<p class="pull-right">Thank You</p>
			@else
			<p>
				You have been redirected here by mistake,
			</p>
			@endif
			Click to <a href="{{route('DummyUserType.login')}}">login</a>
		</div>
	</div>
</div>
@endsection

@push('script')
<script>

</script>
@endpush