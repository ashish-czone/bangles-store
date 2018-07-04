@if($data instanceof \Illuminate\Support\Collection)
    @foreach($data as $media)
        <div id="media_{{$media->id}}" class="media @if(isset($options['class'])) {{$options['class']}} @endif">
            @if(!$media instanceof \Czone\Core\Media\Models\Media)
                @php
                    throw new \Czone\Core\Api\Exceptions\CustomLogicException('Collection elements must be of type \Czone\Core\Media\Models\Media')
                @endphp
            @endif

                {{--IF IMAGE--}}
                @if($media->type==\Czone\Core\Api\BaseModel::MEDIA_TYPE_IMAGE)
                <a target="_blank" href="{{$media->file}}">
                    <img @if(isset($options['height'])) height="{{$options['height']}}"  @endif @if(isset($options['width'])) width="{{$options['width']}}"  @endif class="img-thumbnail" src="{{isset($options['thumbnails'])?$media->file_thumbnails[$options['thumbnails']]:$media->file}}" alt="image" />
                </a>
                @endif
                {{--IF VIDEO--}}
                @if($media->type==\Czone\Core\Api\BaseModel::MEDIA_TYPE_VIDEO)
                <video @if(isset($options['height'])) height="{{$options['height']}}"  @endif @if(isset($options['width'])) width="{{$options['width']}}"  @endif src="{{$media->file}}" controls>

                </video>
                @endif
                {{--IF AUDIO--}}
                @if($media->type==\Czone\Core\Api\BaseModel::MEDIA_TYPE_AUDIO)
                <audio src="{{$media->file}}" controls>

                </audio>
                @endif

                @if(isset($options['delete']) && $options['delete']==false)
                @else
                    <a data-parent="media_{{$media->id}}" data-delete-url="{{url('admin/media/media/delete', ['id' => $media->id])}}" style="cursor: pointer;" onclick="__deleteMedia(this)" class="">delete<i class="fa fa-trash"></i></a>
                @endif

                {!! BsForm::hidden($hiddenFieldName.'['.$media->getKeyName().']', $media->id) !!}

        </div>
    @endforeach

    @elseif($data instanceof \Czone\Core\Media\Models\Media)
        {{--IF IMAGE--}}
        @if($data->type==\Czone\Core\Api\BaseModel::MEDIA_TYPE_IMAGE)
            <img @if(isset($options['height'])) height="{{$options['height']}}"  @endif @if(isset($options['width'])) width="{{$options['width']}}"  @endif class="img-thumbnail" src="{{isset($options['thumbnails'])?$data->file_thumbnails[$options['thumbnails']]:$data->file}}" alt="image" />
        @endif
        {{--IF VIDEO--}}
        @if($data->type==\Czone\Core\Api\BaseModel::MEDIA_TYPE_VIDEO)
            <video @if(isset($options['height'])) height="{{$options['height']}}"  @endif @if(isset($options['width'])) width="{{$options['width']}}"  @endif src="{{$data->file}}" controls>

            </video>
        @endif
        {{--IF AUDIO--}}
        @if($data->type==\Czone\Core\Api\BaseModel::MEDIA_TYPE_AUDIO)
            <audio src="{{$data->file}}" controls>

            </audio>
        @endif
    @else
    @php
        throw new \Czone\Core\Api\Exceptions\CustomLogicException('data must be of type \Czone\Core\Media\Models\Media')
    @endphp
@endif

@push('script')
<script>
    function __deleteMedia(ele)
    {
        var url = $(ele).data('delete-url')
        var parent = $(ele).data('parent')
        if(confirm('Are you sure to delete this item'))
        {
            $.post(url, null, function(data){
                $('#'+parent).css('display', 'none')
                console.log(data)
            }).fail(function(error){
                console.log(error)
            })
        }

    }
    //# sourceURL=media.element.js
</script>
@endpush