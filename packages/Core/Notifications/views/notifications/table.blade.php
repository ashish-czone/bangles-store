@extends('layouts.app')
@section('content')

    <h1 class="text-primary">List: Notifications</h1>
    <div>
        <table class="table table-striped table-hover table-responsive-sm table-bordered">
            @foreach($data as $notification)
                <tr>
                    <td>
                        <div>{!! $notification->data !!}</div><br/>
                        <div class="text-muted">- {{$notification->created_at}}</div>
                    </td>
                </tr>
                @endforeach
        </table>
    </div>
@endsection