@if(\Request::input('pdf') || \Request::input('print'))
    @foreach($items as $item)
        @if(in_array($item->file_metadata['mimetype'], ['image/jpeg', 'image/jpg', 'image/png']))
        <img style="display: block;margin-bottom: 20px;" src="{{$item->file}}" />
        @endif
    @endforeach
@else
<div class="thumbnail-gallery">
    <ul>
        @foreach($items as $item)
        <li>
            <div>
                @if(in_array($item->file_metadata['mimetype'], ['image/jpeg', 'image/jpg', 'image/png']))
                <a href="{{$item->file}}" data-toggle="lightbox" data-max-height="700" data-gallery="lt-gallery-{{$galleryId}}">
                    <img class="img-fluid" src="{{$item->file_thumbnails['SMALL']}}" />
                </a>
                @elseif(in_array($item->file_metadata['mimetype'], ['video/mp4', 'video/mpeg']))
                    <video src="{{$item->file}}" controls/>
                @elseif(in_array($item->file_metadata['mimetype'], ['audio/mp3', 'audio/mpeg']))
                    <audio src="{{$item->file}}" controls/>
                @else
                    <a href="{{$item->file}}" target="_blank">
                        {{$item->file}}
                    </a>
                @endif
            </div>
        </li>
        @endforeach
    </ul>
</div>
@endif

@push('style')
    <style>
        .thumbnail-gallery ul{
            display: flex;
        }
        .thumbnail-gallery ul li{
            margin: 10px;
        }
    </style>
@endpush