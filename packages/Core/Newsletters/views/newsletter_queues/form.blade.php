@extends('layouts.app')
@section('content')
    <div class="panel panel-default">
        <div class="panel-heading">
            <h1>{{!isset($model)||(isset($action) && $action=='add')?'Add':'Edit'}} Newsletter Queue</h1>
        </div>
        <div class="panel-body">
            {!! BsForm::open(['url' => isset($model) && !(isset($action) && $action=='add')?'/admin/newsletters/newsletter_queues/update/'.$model->getKey():'/admin/newsletters/newsletter_queues/save',
            'model' => isset($model)?$model:\Request::old(),
            'method' => 'post'
            ]) !!}
            {!! BsForm::text('sender_email', 'Sender Email') !!}
            {!! BsForm::text('sender_name', 'Sender Name') !!}
            {!! BsForm::text('subject', 'Subject') !!}
            {!! BsForm::editor('body', 'Body', null, ['id' => 'editor']) !!}
            {!! BsForm::radios('send_it', 'Send It', ['now' => 'Now', 'later_on' => 'Later On'], isset($model)?$model->processed?'now':'later_on':'now', true, ['onchange' => 'onSendItClicked(this)']) !!}
            <div class="@if(old('send_it') && old('send_it')=='later_on') @else 'hidden' @endif" id="send_on_date">
                {!! BsForm::date('send_on_date', 'Send On Date', null) !!}
            </div>

            {!!  BsForm::submit('Submit') !!}
            {!! BsForm::close() !!}
        </div>
    </div>

@endsection

@push('script')
<script>
    function onSendItClicked(ele) {
        //console.log(ele)
        if($(ele).val()=='later_on')
        {
            $('#send_on_date').removeClass('hidden')
        }else{
            $('#send_on_date').addClass('hidden')
        }
    }
</script>
@endpush