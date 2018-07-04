@php

    $urls   =   collect([
                    [
                            'url'   =>  url('/admin/questionnaire/questions/index'),
                            'permission'    =>   Auth::user()->can('accessRule', [\Czone\Questionnaire\Models\Question::class, \Czone\Questionnaire\QuestionnaireConstants::PERM_QUESTIONS_VIEW])
                    ]
                ]);
$matches    =  [
                'admin/questionnaire/questions/*'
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
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="{{$urls[0]['url']}}">
        <i class="fa fa-link"></i>
        Questions
    </a>
@endif