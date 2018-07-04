@php

    $urls   =   collect([
                    [
                            'title' =>  'Pages',
                            'url'   =>  url('/admin/cms/pages/index'),
                            'permission'    =>   Auth::user()->can('accessRule', [\Czone\Cms\Models\Page::class, \Czone\Cms\CmsConstants::PERM_PAGES_VIEW])
                    ],
                    [
                        'title' => 'File Editor',
                        'url'   =>  route('files.index'),
                        'permission' => Auth::user()->hasPermission(\Czone\Cms\CmsConstants::PERM_FILES_EDIT)
                    ],
                    [
                        'title' => 'Content Types',
                        'url'   =>  url('/admin/cms/content_types/index'),
                        'permission'=> Auth::user()->hasPermission(\Czone\Cms\CmsConstants::PERM_CONTENT_TYPES_VIEW)
                    ]

                ]);

                $content_types = \Czone\Cms\Models\ContentType::all();
                if($content_types)
                {
                    foreach ($content_types as $type)
                    {
                        $urls[] = [
                        'title' => $type->title,
                        'url'   =>  url('/admin/cms/contents/index?filters[type]='.$type->getKey()),
                        'permission'=> Auth::user()->hasPermission(\Czone\Cms\CmsConstants::PERM_CONTENTS_VIEW)
                    ];
                    }
                }


$matches    =  [
                'admin/cms/pages/*',
                'admin/cms/files/*',
                'admin/cms/content_types/*',
                'admin/cms/contents/*'
               ];

$matched    =   false;

foreach ($matches as $match)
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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="#pagesSubmenu" data-toggle="collapse" aria-expanded="{{$active    ||  $matched?'true':'false'}}">
        <i class="fa fa-link"></i>
        Pages
    </a>
    <ul class="{{$active    ||  $matched ? 'in':''}} collapse list-unstyled" id="pagesSubmenu" aria-expanded="true" style="">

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