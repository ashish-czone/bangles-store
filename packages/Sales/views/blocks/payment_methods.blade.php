@php
    $paymentMethods = \Czone\Sales\Models\PaymentMethod::with('image')->get();
@endphp
<ul id="payments" class="list-inline animated">
    @foreach($paymentMethods as $paymentMethod)
        <li class="btooltip tada" data-toggle="tooltip" data-placement="top" title="" data-original-title="{{$paymentMethod->title}}">
            @if($paymentMethod->image)
                <img src="{{$paymentMethod->image->file_thumbnails['SMALL']}}" />
            @endif

        </li>
    @endforeach
</ul>
