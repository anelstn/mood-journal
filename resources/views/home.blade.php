<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('lang.app_name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
    <style>
        .top-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        .sticky-ad {
            position: sticky;
            top: 20px;
        }
        details > summary {
            list-style: none;
            cursor: pointer;
        }
        details > summary::-webkit-details-marker {
            display: none;
        }
    </style>
</head>
<body class="bg-light">
<div class="container py-4">
    @include('partials.language-switcher')

    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="card top-card p-4">
                <h1 class="mb-3 responsive-title">{{ __('lang.app_name') }}</h1>
                <p class="lead mb-4 responsive-lead">
                    {{ __('lang.lead_text') }}
                </p>
                <p class="mb-1">
                    <strong>{{ __('lang.logged_in_as') }}:</strong> {{ auth()->user()->name }}
                </p>
                <p class="mb-3">
                    <strong>{{ __('lang.roles') }}:</strong> {{ auth()->user()->getRoleNames()->join(', ') }}
                </p>
                <div class="d-flex align-items-center gap-2 mt-2 flex-wrap mobile-stack">
                    @canany(['view_own_mood_entries', 'view_public_mood_entries', 'view_psychologist_mood_entries'])
                        <a href="{{ route('mood_entries.index') }}" class="btn btn-outline-success">{{ __('lang.open_mood_entries') }}</a>
                    @endcanany
                    <a href="{{ route('mail.demo') }}" class="btn btn-outline-dark">{{ __('lang.email_demo') }}</a>
                    @can('view_ads')
                        <button id="showAd" class="btn btn-primary">{{ __('lang.show_ad') }}</button>
                    @endcan
                    <form action="{{ route('logout') }}" method="POST" class="ms-auto">
                        @csrf
                        <button type="submit" class="btn btn-danger">{{ __('lang.logout') }}</button>
                    </form>
                </div>
                @if($adminStats)
                    <div class="alert alert-warning mt-3 mb-0">
                        <strong>{{ __('lang.admin_summary') }}:</strong><br>
                        {{ __('lang.users') }}: {{ $adminStats['users_count'] }}<br>
                        {{ __('lang.entries') }}: {{ $adminStats['entries_count'] }}<br>
                        {{ __('lang.moderator_replies') }}: {{ $adminStats['moderator_replies_count'] }}
                    </div>
                @endif
            </div>
        </div>

        @can('view_ads')
        <div class="col-lg-4">
            <div id="adBox" class="card top-card text-center sticky-ad" style="display:none;">
                <div class="card-body">
                    <h5 class="card-title text-primary">{{ __('lang.ad_title') }}</h5>
                    <p id="adTextSmall" class="card-text mb-1">
                        {{ __('lang.ad_small') }}
                    </p>
                    <p id="adTextFull" class="card-text" style="display:none;">
                        {{ __('lang.ad_full') }}
                    </p>
                    <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
                        <button id="toggleText" class="btn btn-sm btn-outline-primary">{{ __('lang.learn_more') }}</button>
                        <button id="hideAd" class="btn btn-sm btn-outline-secondary">{{ __('lang.hide') }}</button>
                        <button id="stopAnim" class="btn btn-sm btn-outline-danger">{{ __('lang.stop') }}</button>
                    </div>
                </div>
            </div>
        </div>
        @endcan
    </div>
    <hr class="my-5">
    @can('view_premium_analytics')
    <h2 class="mb-4">{{ __('lang.premium_analytics') }}</h2>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card p-3 shadow">
                <h5 class="text-center">{{ __('lang.chart_bar_weekly') }}</h5>
                <canvas id="barChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 shadow">
                <h5 class="text-center">{{ __('lang.chart_line_monthly') }}</h5>
                <canvas id="lineChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 shadow">
                <h5 class="text-center">{{ __('lang.chart_pie_monthly') }}</h5>
                <canvas id="pieChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 shadow">
                <h5 class="text-center">{{ __('lang.chart_polar_yearly') }}</h5>
                <canvas id="polarChart"></canvas>
            </div>
        </div>
    </div>
    @else
        <div class="alert alert-info">
            {{ __('lang.advanced_analytics_notice') }}
        </div>
    @endcan
</div>
<script>
$(document).ready(function(){
    const learnMoreText = @json(__('lang.learn_more'));
    const showLessText = @json(__('lang.show_less'));
    if ($("#showAd").length) {
        $("#showAd").click(function(){
            $("#adBox").fadeIn(1000).fadeTo(1000, 0.95);
        });
        $("#toggleText").click(function(){
            if($("#adTextFull").is(":visible")){
                $("#adTextFull").stop().slideUp(3000).fadeOut(1000);
                $(this).text(learnMoreText);
            } else {
                $("#adTextFull").stop().slideDown(3000).fadeIn(1000);
                $(this).text(showLessText);
            }
        });
        $("#hideAd").click(function(){
            $("#adBox").stop().fadeOut(1000).slideUp(1000);
        });
        $("#stopAnim").click(function(){
            $("#adBox, #adTextFull, #adTextSmall").stop();
        });
    }
    const weekLabels = [
        @json(__('lang.week.mon')),
        @json(__('lang.week.tue')),
        @json(__('lang.week.wed')),
        @json(__('lang.week.thu')),
        @json(__('lang.week.fri')),
        @json(__('lang.week.sat')),
        @json(__('lang.week.sun'))
    ];
    const weekMoodData = [3, 4, 2, 5, 4, 3, 5];
    const monthLabels = [
        @json(__('lang.month_weeks.w1')),
        @json(__('lang.month_weeks.w2')),
        @json(__('lang.month_weeks.w3')),
        @json(__('lang.month_weeks.w4'))
    ];
    const monthMoodData = [15, 18, 12, 20];
    const monthMoodTypes = [
        @json(__('lang.moods.happy')),
        @json(__('lang.moods.sad')),
        @json(__('lang.moods.angry')),
        @json(__('lang.moods.relaxed'))
    ];
    const monthMoodDistribution = [45, 18, 10, 27];
    const yearMoodTypes = [
        @json(__('lang.moods.happy')),
        @json(__('lang.moods.sad')),
        @json(__('lang.moods.angry')),
        @json(__('lang.moods.relaxed'))
    ];
    const yearMoodDistribution = [520, 210, 95, 330];

    const barEl = document.getElementById("barChart");
    if (barEl) {
    new Chart(barEl, {
        type: "bar",
        data: {
            labels: weekLabels,
            datasets: [{
                label: @json(__('lang.chart_dataset_mood_level')),
                data: weekMoodData,
                backgroundColor: "rgba(54, 162, 235, 0.6)"
            }]
        },
        options: { responsive: true }
    });

    new Chart(document.getElementById("lineChart"), {
        type: "line",
        data: {
            labels: monthLabels,
            datasets: [{
                label: @json(__('lang.chart_dataset_monthly_trend')),
                data: monthMoodData,
                borderColor: "rgba(75, 192, 192, 1)",
                fill: false,
                tension: 0.3
            }]
        },
        options: { responsive: true }
    });

    new Chart(document.getElementById("pieChart"), {
        type: "pie",
        data: {
            labels: monthMoodTypes,
            datasets: [{
                data: monthMoodDistribution,
                backgroundColor: ["#4CAF50", "#F44336", "#FF9800", "#2196F3"]
            }]
        },
        options: { responsive: true }
    });

    new Chart(document.getElementById("polarChart"), {
        type: "polarArea",
        data: {
            labels: yearMoodTypes,
            datasets: [{
                data: yearMoodDistribution,
                backgroundColor: ["#4CAF50", "#F44336", "#FF9800", "#2196F3"]
            }]
        },
        options: { responsive: true }
    });
    }
});
</script>
</body>
</html>