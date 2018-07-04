@php
    $urls = collect([
                        [
                            'title' =>  'Users',
                            'url'   =>  url('/admin/users/users/index'),
                            'permission'    =>  Auth::user()->can('accessRule', [\Czone\Core\Users\Models\User::class, \Czone\Core\Users\UsersConstants::PERM_USERS_VIEW])
                        ],
                        [
                            'title' =>  'User Roles',
                            'url'   =>  url('/admin/roles/roles/index?type='.\Czone\Core\Users\Models\User::ROLE_TYPE),
                            'permission'    =>  Auth::user()->can('accessRule', [Czone\Core\Roles\Models\Role::class, \Czone\Core\Roles\RolesConstants::PERM_ROLES_VIEW])
                        ]

                ]);

                /**
                    matches is getting used by inner urls of pkg eg: add, edit, delete
                */

    $matches    =  [
                        'admin/roles/roles/*',
                        'admin/users/users/*'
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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="#users" data-toggle="collapse" aria-expanded="{{$active    ||  $matched?'true':'false'}}">
        <i class="fa fa-th-list"></i>
        Users
    </a>
    <ul class="{{$active    ||  $matched ? 'in':''}} collapse list-unstyled" id="users" aria-expanded="{{$active    ||  $matched?'true':'false'}}" style="">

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