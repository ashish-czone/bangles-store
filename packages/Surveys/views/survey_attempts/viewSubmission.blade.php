@extends('layouts.app', ['title' => $surveyAttempt->surveyable->client->name.'-Report-'.\Carbon\Carbon::parse($surveyAttempt->submitted_at)->format('Y-m-d')])
@section('content')

    <style>
        @media print {
            body {
                -webkit-print-color-adjust: exact;
            }
            .table tr.category-heading {
                background: #0E5005!important;
            }
        }
        img{
            max-width: 100%;
        }
        .report, .table{
            font-family: Arial, Helvetica, sans-serif;
            color: #444444;
        }
        .report-overview{
            text-align: center;
        }
        .chart-container{
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }

        .table-bordered{
            border:1px solid #dee2e6;
            width: 100%;
            max-width: 100%;
            margin-bottom: 1rem;
            border-collapse:collapse;
        }

        .table-bordered th, .table-bordered td{
            border: 1px solid #dee2e6;
        }

        .table th, .table td{
            padding: 0.75rem;
            vertical-align: top;
        }

        .survey-heading{
            text-align: center;
            text-transform: uppercase;
            font-weight: 800;
            font-size: 32px;
            margin: 30px 0  10px 0;
            font-family: Arial, Helvetica, sans-serif;
        }

        .category-heading{
            background-color: #0E5005!important;
            color: cornsilk;
            font-size: 20px;
            font-weight: 800;
            text-transform: uppercase;
            font-family: Courier New, Arial, Helvetica, sans-serif;
        }
        .comment{
            text-transform: capitalize;
            margin-bottom: 10px;
        }

        .comment-text{
            color:#888888;
        }

        .score{
            font-weight: 600;
            background-color: cornsilk;
        }
        .font-weight-bold{
            font-weight: 500;
        }
        .question{
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 20px;
        }
        .answer{
            font-weight: bold;
        }
        .address{
            text-transform: capitalize;
        }

        .poor{
            color: red;
        }
        .adequate{
            color: orange;
        }
        .good{
            color: mediumseagreen;
        }
        .very-good{
            color: darkgreen;
        }

        .gallery-container{
            border-bottom: 1px dotted #cccccc;
        }
        .small-heading{
            font-size: 20px;
            font-weight: 600;
            text-transform: uppercase;
            margin: 20px;
        }
        .emoticon{
            margin: 20px 0 10px 0;
        }
        .perormance-text{
            font-size:25px;
        }
        .client-logo{
            height: 120px;
        }
    </style>

    @if(empty($surveySubmissions))
        <div class="bg bg-warning">No Answers submitted for this survey yet.</div>
    @else
        <div class="report">
            @if($surveyAttempt->surveyable->client->logo)
                <img class="client-logo" src="{{$surveyAttempt->surveyable->client->logo->file}}"/>
            @endif
            @if(!\Request::input('print'))
                <a style="float: right;font-weight: 600" href="{{url_merge(['print' => 1])}}">[Print]</a>
            @endif
        <section class="report-overview">
            <h1 class="survey-heading">Mystery Audit checklist for {{$surveyAttempt->surveyable->client->name}}</h1>
            <div>
                <span class="font-weight-bold">Outlet:</span> <span class="address">{{$surveyAttempt->surveyable->location}}</span>
            </div>
            <div>
                <span class="font-weight-bold">Audited at:</span> @date($surveyAttempt->submitted_at)
            </div>
            <img class="emoticon" src="{{asset(theme_url('images/'.\Czone\Surveys\SurveysHelper::getGrade($surveySubmissions->avg('score')).'.png'))}}">
            <div class="perormance-text {{\Czone\Surveys\SurveysHelper::getGrade($surveySubmissions->avg('score'))}}">
                Performance: {{studly_case(\Czone\Surveys\SurveysHelper::getGrade($surveySubmissions->avg('score')))}} {{round($surveySubmissions->avg('score'),2)}}%
            </div>

                <div id="chart_div" class="chart-container"></div>
                <div id="bar_chart_div" class="chart-container"></div>

        </section>

        {{--<section class="category-summary">
            <h3>Categorywise summary</h3>
            <table class="table">
                @foreach($surveySubmissions->groupBy('category') as $category => $categorySubmissions)
                    <tr>
                        <td>
                            <div>{{$category}} </div>
                        </td>
                        <td>
                            <span>{{round($categorySubmissions->avg('score'),2)}}</span>
                        </td>

                    </tr>
                @endforeach
            </table>
        </section>--}}

        <table class="table table-bordered">

            @foreach($surveySubmissions->groupBy('category') as $category => $categorySubmissions)
                <tr class="category-heading">
                    <td>
                        <div>{{$category}} </div>
                    </td>
                    <td>
                        <span class="score {{\Czone\Surveys\SurveysHelper::getGrade($categorySubmissions->avg('score'))}}">{{round($categorySubmissions->avg('score'),2)}}%</span>
                    </td>

                </tr>

                @foreach($categorySubmissions as $categorySubmission)
                    <tr>
                        <td>
                            <div>
                                <div class="question">
                                    {{ $loop->iteration }}. {{$categorySubmission->question}}
                                </div>
                                @if($categorySubmission->surveyAttemptAnswer->comment)
                                <div class="comment">
                                    <span class="font-weight-bold">Comment:</span>
                                    <span class="comment-text {{\Czone\Surveys\SurveysHelper::getGrade($categorySubmission->score)}}">{{$categorySubmission->surveyAttemptAnswer->comment}}</span>
                                </div>
                                @endif
                                @if(!empty($categorySubmission->surveyAttemptAnswer->images))
                                <div class="images">
                                    {!! \Czone\Core\Media\MediaHelper::gallery($categorySubmission->surveyAttemptAnswer->images, $categorySubmission->surveyAttemptAnswer->id) !!}

                                </div>
                                @endif
                            </div>

                        </td>
                        <td>
                            <span class="answer">{{$categorySubmission->answer}}</span>

                            <span class="score {{\Czone\Surveys\SurveysHelper::getGrade($categorySubmission->score)}}">{{round($categorySubmission->score,2)}}%</span>
                        </td>
                    </tr>
                @endforeach



            @endforeach
        </table>
        </div>

        @if(!$surveyAttempt->images->isEmpty())
            <div class="gallery-container">
                <div class="small-heading">Images</div>
                {!! \Czone\Core\Media\MediaHelper::gallery($surveyAttempt->images, 'images') !!}
            </div>

        @endif

        @if(!\Request::input('pdf'))
            @if($surveyAttempt->videos)
                <div class="gallery-container">
                    <div class="small-heading">Videos</div>
                    {!! \Czone\Core\Media\MediaHelper::gallery($surveyAttempt->videos, 'videos') !!}
                </div>
            @endif
            @if($surveyAttempt->audios)
                <div class="gallery-container">
                    <div class="small-heading">Audio</div>
                {!! \Czone\Core\Media\MediaHelper::gallery($surveyAttempt->audios, 'audios') !!}
                </div>
            @endif
        @endif

        @if($surveyAttempt->notes)
            <div class="gallery-container">
                <div class="small-heading">Notes</div>
                {!! $surveyAttempt->notes !!}
            </div>
        @endif
    @endif
@endsection

@push('script')
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <script type="text/javascript">
        google.charts.load("current", {packages:['corechart', 'gauge', 'bar']});
        google.charts.setOnLoadCallback(drawChart);
        google.charts.setOnLoadCallback(drawBarChart);

        function drawBarChart() {

            var data = google.visualization.arrayToDataTable([
                ['Category', 'Score', { role: 'style' }, { role: 'annotation' } ],
                @foreach($surveySubmissions->groupBy('category') as $category => $categorySubmissions)
                ['{{$category}}', {{round($categorySubmissions->avg('score'),2)}}, null,'{{round($categorySubmissions->avg('score'),2)}}%'],
                @endforeach
            ]);



            var options = {
                title: "Category wise performance",
                width: 900,
                height: 400,
                hAxis: {
                    title: 'Score',
                    minValue: 0,
                    maxValue:100
                },
                vAxis: {
                    title: 'Category'
                }
            };

            var chart = new google.visualization.BarChart(document.getElementById('bar_chart_div'));
            chart.draw(data, options);
        }

        function drawChart() {

            var data = google.visualization.arrayToDataTable([
                ['Label', 'Value'],
                ['Performance', {{round($surveySubmissions->avg('score'),2)}} ]
            ]);

            var options = {
                width: 300, height: 250,
                redFrom:0, redTo:55,
                yellowFrom: 55, yellowTo:85,
                greenFrom:85, greenTo:100,
                minorTicks: 4
            };

            var chart = new google.visualization.Gauge(document.getElementById('chart_div'));


            // Wait for the chart to finish drawing before calling the getImageURI() method.
            google.visualization.events.addListener(chart, 'ready', function () {
                //send data to the server for saving the chart as image.
                /**
                 *

                $.post('{{route('media.upload', [
                'guard' => config('auth.defaults.guard'),
                'uploadable_type' => 'survey_attempts',
                'uploadable_id' => $surveyAttempt->id
                ])}}', {
                    type:'gauge-chart',
                    file: [
                        chart.getImageURI()
                    ]
                })
                    .done(function (data) {
                        toastr.success('Chart saved');
                    })
                 */

            });

            chart.draw(data, options);

        }
    </script>
@endpush