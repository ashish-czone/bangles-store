<div id="mail_settings">
    {!! BsForm::select('settings[mail.driver]', 'Mail Driver',['log' => 'Log', 'smtp' => 'SMTP', 'mail' => 'mail', 'sendmail' => 'sendmail'], config('mail.driver'), ['v-on:change' => 'driverChanged']) !!}
    {!! BsForm::text('settings[mail.from.address]', 'Default From address', config('mail.from.address')) !!}
    {!! BsForm::text('settings[mail.from.name]', 'Default From Name', config('mail.from.name')) !!}
    <div :class="options?'':'hidden'">
        {!! BsForm::text('settings[mail.host]', 'Mail Host', config('mail.host')) !!}
        {!! BsForm::text('settings[mail.port]', 'Mail Port', config('mail.port')) !!}
        {!! BsForm::text('settings[mail.username]', 'Mail UserName', config('mail.username')) !!}
        {!! BsForm::text('settings[mail.password]', 'Mail Password', config('mail.password')) !!}
    </div>
</div>


@push('script')
<script>
    var vue = new Vue({
                    el:'#mail_settings',
                    data:{
                        options: {!! config('mail.driver')=='smtp'?1:0 !!}
                    },
                    methods:{
                       driverChanged: function (event) {
                           if(event.target.value=='smtp')
                           {
                               this.options = 1
                           }else{
                               this.options = 0
                           }
                       }
                    }
                })
</script>
@endpush