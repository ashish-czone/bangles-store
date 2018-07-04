<div>
    <h4>Thumbnails</h4>
    <div class="row d-flex align-items-center">
        <div class="col">Size</div>
        <div class="col">{!! BsForm::text('settings[payment_methods.thumbnails.SMALL.width]', 'Width', config('payment_methods.thumbnails.SMALL.width', NULL)) !!}</div>
        <div class="col">{!! BsForm::text('settings[payment_methods.thumbnails.SMALL.height]', 'Height', config('payment_methods.thumbnails.SMALL.height', NULL)) !!}</div>
    </div>
</div>