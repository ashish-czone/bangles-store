@php
    $urls = collect([
                        [
                            'title' =>  'Newsletter Templates',
                            'url'   =>  url('/admin/newsletters/newsletter_templates/index'),
                            'permission'    =>  Auth::user()->can('accessRule', [\Czone\Core\Newsletters\Models\NewsletterTemplate::class, \Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_TEMPLATES_VIEW])
                        ],
                        [
                            'title' =>  'Newsletter Subscribers',
                            'url'   =>  url('/admin/newsletters/newsletter_subscribers/index'),
                            'permission'    =>  Auth::user()->can('accessRule', [\Czone\Core\Newsletters\Models\NewsletterSubscriber::class, \Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_SUBSCRIBERS_VIEW])
                        ],
                        [
                            'title' =>  'Newsletter Queues',
                            'url'   =>  url('/admin/newsletters/newsletter_queues/index'),
                            'permission'    => Auth::user()->can('accessRule', [\Czone\Core\Newsletters\Models\NewsletterQueue::class, \Czone\Core\Newsletters\NewslettersConstants::PERM_NEWSLETTER_QUEUES_VIEW])
                        ]

                ]);

                /**
                    matches is getting used by inner urls of pkg eg: add, edit, delete
                */

    $matches    =  [
                        'admin/newsletters/newsletter_queues/*',
                        'admin/newsletters/newsletter_subscribers/*',
                        'admin/newsletters/newsletter_templates/*'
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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="#newsletter" data-toggle="collapse" aria-expanded="{{$active    ||  $matched?'true':'false'}}">
        <i class="fa fa-clone"></i>
        Marketing
    </a>
    <ul class="{{$active    ||  $matched ? 'in':''}} collapse list-unstyled" id="newsletter" aria-expanded="{{$active    ||  $matched?'true':'false'}}" style="">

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