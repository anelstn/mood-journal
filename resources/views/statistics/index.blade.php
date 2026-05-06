<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('lang.statistics') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
</head>
<body class="bg-light">
<div class="container py-4">
    @include('partials.language-switcher')

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h1 class="h3 mb-0">{{ __('lang.statistics') }}</h1>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">{{ __('lang.back_to_home') }}</a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h6 text-muted mb-2">{{ __('lang.total_entries') }}</h2>
                    <p class="display-6 mb-0">{{ $analyticsData['totalEntries'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h6 text-muted mb-2">{{ __('lang.monthly_average') }}</h2>
                    <p class="display-6 mb-0">{{ $analyticsData['monthlyAverage'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card p-3 shadow-sm border-0">
                <h2 class="h5 text-center">{{ __('lang.chart_bar_weekly') }}</h2>
                <canvas id="barChart"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card p-3 shadow-sm border-0">
                <h2 class="h5 text-center">{{ __('lang.chart_line_monthly') }}</h2>
                <canvas id="lineChart"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card p-3 shadow-sm border-0">
                <h2 class="h5 text-center">{{ __('lang.chart_pie_monthly') }}</h2>
                <canvas id="pieChart"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card p-3 shadow-sm border-0">
                <h2 class="h5 text-center">{{ __('lang.chart_polar_yearly') }}</h2>
                <canvas id="polarChart"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    const weekLabels = [
        @json(__('lang.week.mon')),
        @json(__('lang.week.tue')),
        @json(__('lang.week.wed')),
        @json(__('lang.week.thu')),
        @json(__('lang.week.fri')),
        @json(__('lang.week.sat')),
        @json(__('lang.week.sun'))
    ];
    const weekMoodData = @json($analyticsData['weeklyData']);
    const monthLabels = @json($analyticsData['monthLabels']);
    const monthMoodData = @json($analyticsData['monthMoodData']);
    const monthMoodTypes = @json($analyticsData['monthMoodTypes']);
    const monthMoodDistribution = @json($analyticsData['monthMoodDistribution']);
    const yearMoodTypes = @json($analyticsData['yearMoodTypes']);
    const yearMoodDistribution = @json($analyticsData['yearMoodDistribution']);

    new Chart(document.getElementById("barChart"), {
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
                backgroundColor: ["#4CAF50", "#F44336", "#FF9800", "#2196F3", "#6A1B9A"]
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
                backgroundColor: ["#4CAF50", "#F44336", "#FF9800", "#2196F3", "#6A1B9A"]
            }]
        },
        options: { responsive: true }
    });
</script>
</body>
</html>
