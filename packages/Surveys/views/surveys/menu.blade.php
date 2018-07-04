@php

    $urls   =   collect([
                    [
                            'url'   =>  url('/admin/surveys/surveys/index'),
                            'permission'    =>   Auth::user()->can('accessRule', [\Czone\Surveys\Models\Survey::class, \Czone\Surveys\SurveysConstants::PERM_SURVEYS_VIEW])
                    ],
                    [
                            'url'   =>  url('/admin/surveys/survey_attempts/index'),
                            'permission'    =>   Auth::user()->can('accessRule', [\Czone\Surveys\Models\SurveyAttempt::class, \Czone\Surveys\SurveysConstants::PERM_SURVEY_ATTEMPTS_VIEW])
                    ]
                ]);
$matches    =  [
                'admin/surveys/surveys/*',
                'admin/surveys/survey_attempts/*'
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

@if($urls[0]['permission'])
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="{{$urls[0]['url']}}">
        <i class="fa fa-link"></i>
        Surveys
    </a>
@endif
@if($urls[1]['permission'])
    <a class="{{$active    ||  $matched?'':'collapsed'}}" href="{{$urls[1]['url']}}">
        <i class="fa fa-link"></i>
        Survey Attempts
    </a>
@endif
