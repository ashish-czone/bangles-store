@extends('layouts.app')
@section('content')
    <div style="display: flex;height: 40px;color: white; background-color: #b93c2f;">
        <div style="flex: 1 0 0; display: flex;align-items: center;justify-content: center">
            Amazing styles
        </div>
        <div style="flex: 1 0 0;display: flex;align-items: center;justify-content: center">
            Cash on Delivery
        </div>
        <div style="flex: 1 0 0;display: flex;align-items: center;justify-content: center">
            Amazing styles
        </div>
    </div>
    {!! \Czone\Theme\Themes\ThemeHelper::themePosition('content') !!}
@endsection
