@php

                $urls = collect([]);

                foreach(\Czone\Core\Masters\Masters::getMasterSegments() as $segment)
                {
                    $param = $segment['params'];
                   if (!Auth::user()->hasPermission($param['permissionAlias']))
                   {
                      continue;
                   }

                   $param['permission'] = true;
                   $urls->push($param);
                }


                /**
                    matches is getting used by inner urls of pkg eg: add, edit, delete
                */

    $matched    =   false;

    foreach ($urls->pluck('match') as $match)
    {
        if(is_string($match) && \Request::is($match))
        {
             $matched   =   true;
             break;
        }
    }

    $active = $urls->pluck('url')->contains(url()->current());

@endphp

@if($urls->pluck('permission')->contains(true))
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="#masters" data-toggle="collapse" aria-expanded="{{$active    ||  $matched?'true':'false'}}">
        <i class="fa fa-cog"></i>
        Masters
    </a>
    <ul class="{{$active    ||  $matched ? 'in':''}} collapse list-unstyled" id="masters" aria-expanded="{{$active    ||  $matched?'true':'false'}}" style="">

        @foreach($urls as $url)
            @if(!$url['permission'])
                @php continue;  @endphp
            @endif
            <li class="{{url($url['url']) == url()->current() ? 'active' : ''}}">
                <a href="{{url($url['url'])}}">
                    {{$url['title']}}
                </a>
            </li>
        @endforeach

    </ul>
@endif