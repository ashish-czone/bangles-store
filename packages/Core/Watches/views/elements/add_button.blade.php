<span onclick="postUrl(event, this);">
    @if(Auth::check())
            <a class="
        @if(!$watchable->authUserWatch)
                    hidden
        @endif" data-href="{{route('watches.delete', ['watchable_type' => $watchable->getTable(), 'watchable_id' => $watchable->getKey(), '_token' => csrf_token()])}}"><i class="glyphicon"></i>Remove From Wishlist<i class="fa fa-spin fa-spinner hidden"></i></a>

        <a class="
        @if($watchable->authUserWatch)
                hidden
        @endif" data-href="{{route('watches.add', ['watchable_type' => $watchable->getTable(), 'watchable_id' => $watchable->getKey(), '_token' => csrf_token()])}}"><i class="@if(isset($icon_class)){{$icon_class}}@else{{'glyphicon glyphicon-heart'}}@endif"></i>Add To Wishlist<i class="fa fa-spin fa-spinner hidden"></i></a>
    @else
        <a class="" data-href="{{route('watches.add', ['watchable_type' => $watchable->getTable(), 'watchable_id' => $watchable->getKey(), '_token' => csrf_token()])}}"><i class="@if(isset($icon_class)){{$icon_class}}@else{{'glyphicon glyphicon-heart'}}@endif"></i>Add To Wishlist<i class="fa fa-spin fa-spinner hidden"></i></a>
    @endif
</span>

@push('script')
<script>
    function postUrl(evt, ele) {
        var spinner = $(ele).find('a:visible').find('.fa.hidden');
        spinner.removeClass('hidden');
        $.post($(ele).find('a:visible').data('href'),function (data) {
            $(ele).find('a').toggleClass('hidden');
            spinner.addClass('hidden');
        }).fail(function(error){
            spinner.addClass('hidden');

            resp = JSON.parse(error.responseText)
            if(resp.redirect_url)
            {
                window.location.href = resp.redirect_url
            }
        });
        evt.preventDefault();
    }

    //# sourceURL=addtowishlist.js
</script>
@endpush