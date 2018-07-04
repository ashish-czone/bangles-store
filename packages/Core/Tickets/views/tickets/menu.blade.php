@php
    $urls = collect([
                        [
                            'title' =>  'Tickets',
                            'url'   =>  url('/admin/tickets/tickets/index'),
                            'permission'    =>  Auth::user()->can('accessRule', [\Czone\Core\Tickets\Models\Ticket::class, \Czone\Core\Tickets\TicketConstants::PERM_TICKETS_VIEW])
                        ]

                ]);

                /**
                    matches is getting used by inner urls of pkg eg: add, edit, delete
                */

    $matches    =  [
                        'admin/tickets/tickets/*',
                   ];

    $matched    =   false;

    foreach($matches as $match)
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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="{{url('/admin/tickets/tickets/index')}}" aria-expanded="{{$active    ||  $matched?'true':'false'}}">
        <i class="fa fa-link"></i>
        Tickets
    </a>
@endif