<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Digital Mood & Self-Care Journal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-4">
        <div class="flex-grow-1">
            <h1 class="mb-3">Digital Mood & Self-Care Journal</h1>
            <p class="lead">
                Track your emotions, reflect daily, and analyze patterns in your mood using a secure digital journal.
            </p>
            <p class="mb-1">
                <strong>Logged in as:</strong> {{ auth()->user()->name }}
            </p>
            <p>
                <strong>Role(s):</strong> {{ auth()->user()->getRoleNames()->join(', ') }}
            </p>
            <div class="d-flex align-items-center gap-2 mt-2 flex-wrap">
                @canany(['view_own_mood_entries', 'view_public_mood_entries', 'view_psychologist_mood_entries'])
                    <a href="{{ route('mood_entries.index') }}" class="btn btn-outline-success">Open Mood Entries</a>
                @endcanany
                <a href="{{ route('mail.demo') }}" class="btn btn-outline-dark">Email Demo</a>
                @can('view_ads')
                    <button id="showAd" class="btn btn-primary">Show Advertisement</button>
                @endcan
            </div>
            <div class="mt-3">
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Logout</button>
                </form>
            </div>
            @if($adminStats)
                <div class="alert alert-warning mt-3">
                    <strong>Admin Panel Summary:</strong><br>
                    Users: {{ $adminStats['users_count'] }}<br>
                    Mood entries: {{ $adminStats['entries_count'] }}<br>
                    Moderator replies: {{ $adminStats['moderator_replies_count'] }}
                </div>
            @endif
        </div>
        @can('view_ads')
        <div id="adBox" class="card shadow text-center" style="width:300px; display:none;">
            <div class="card-body">
                <h5 class="card-title text-primary">Extended Mood Analytics</h5>
                <p id="adTextSmall" class="card-text" style="margin-bottom:0;">
                    Unlock Advanced Mood Insights.
                </p>
                <p id="adTextFull" class="card-text" style="display:none; margin-top:0;">
                    Discover your emotions in a simple and clear way. Use extended filters, easy charts, and long-term mood statistics to understand how you feel every day. See your emotional patterns, improve your self-care habits, and track your personal growth over time.
                </p>
                <div class="d-flex justify-content-center gap-2 mt-3 flex-wrap">
                    <button id="toggleText" class="btn btn-sm btn-outline-primary">Learn more</button>
                    <button id="hideAd" class="btn btn-sm btn-outline-secondary">Hide</button>
                    <button id="stopAnim" class="btn btn-sm btn-outline-danger">Stop</button>
                </div>
            </div>
        </div>
        @endcan
    </div>
    <hr class="my-5">
    @can('view_premium_analytics')
    <h2 class="mb-4">Premium Mood Analytics</h2>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card p-3 shadow">
                <h5 class="text-center">Bar Chart (Weekly)</h5>
                <canvas id="barChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 shadow">
                <h5 class="text-center">Line Chart (Monthly Trend)</h5>
                <canvas id="lineChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 shadow">
                <h5 class="text-center">Pie Chart (Monthly Distribution)</h5>
                <canvas id="pieChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3 shadow">
                <h5 class="text-center">Polar Area Chart (Yearly Distribution)</h5>
                <canvas id="polarChart"></canvas>
            </div>
        </div>
    </div>
    @else
        <div class="alert alert-info">
            Advanced analytics are available for Premium users. Your journal entries are still available in Mood Entries.
        </div>
    @endcan
</div>
<script>
$(document).ready(function(){
    if ($("#showAd").length) {
        $("#showAd").click(function(){
            $("#adBox").fadeIn(1000).fadeTo(1000, 0.95);
        });
        $("#toggleText").click(function(){
            if($("#adTextFull").is(":visible")){
                $("#adTextFull").stop().slideUp(3000).fadeOut(1000);
                $(this).text("Learn more");
            } else {
                $("#adTextFull").stop().slideDown(3000).fadeIn(1000);
                $(this).text("Show less");
            }
        });
        $("#hideAd").click(function(){
            $("#adBox").stop().fadeOut(1000).slideUp(1000);
        });
        $("#stopAnim").click(function(){
            $("#adBox, #adTextFull, #adTextSmall").stop();
        });
    }
    const weekLabels = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];
    const weekMoodData = [3, 4, 2, 5, 4, 3, 5];
    const monthLabels = ["Week 1", "Week 2", "Week 3", "Week 4"];
    const monthMoodData = [15, 18, 12, 20];
    const monthMoodTypes = ["Happy", "Sad", "Angry", "Relaxed"];
    const monthMoodDistribution = [45, 18, 10, 27];
    const yearMoodTypes = ["Happy", "Sad", "Angry", "Relaxed"];
    const yearMoodDistribution = [520, 210, 95, 330];

    const barEl = document.getElementById("barChart");
    if (barEl) {
    new Chart(barEl, {
        type: "bar",
        data: {
            labels: weekLabels,
            datasets: [{
                label: "Mood Level (1-5)",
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
                label: "Monthly Mood Trend",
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