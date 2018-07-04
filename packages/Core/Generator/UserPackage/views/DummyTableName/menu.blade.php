@php

    $urls   =   collect([
                    [
                            'url'   =>  url('/admin/DummyTableName/DummyTableName/index'),
                            'permission'    =>   Auth::user()->can('accessRule', [\DummyNamespace\Models\DummyClassName::class, \DummyNamespace\DummyConstantsClass::PERM_DUMMYTABLENAME_VIEW])
                    ]
                ]);

$matches    =  [
                'admin/DummyTableName/DummyTableName/*'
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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="{{url('/admin/DummyTableName/DummyTableName/index')}}">
        <i class="fa fa-link"></i>
        DummyPluralClassName
    </a>
@endif