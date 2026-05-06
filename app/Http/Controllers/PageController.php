<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MoodEntry;
use App\Models\MoodEntryMessage;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class PageController extends Controller {
    public function home() {
        $adminStats = null;
        $analyticsData = null;
        if (Auth::user()->can('manage_users')) {
            $adminStats = [
                'users_count' => User::count(),
                'entries_count' => MoodEntry::count(),
                'moderator_replies_count' => MoodEntryMessage::query()
                    ->whereHas('user.roles', function ($query) {
                        $query->where('name', 'moderator');
                    })
                    ->count(),
            ];
        }
        if (Auth::user()->can('view_premium_analytics')) {
            $analyticsData = $this->buildAnalyticsData(Auth::id());
        }

        return view('home', compact('adminStats', 'analyticsData'));
    }
    public function statistics() {
        abort_unless(Auth::user()->can('view_premium_analytics'), 403);
        $analyticsData = $this->buildAnalyticsData(Auth::id());

        return view('statistics.index', compact('analyticsData'));
    }
    public function showLogin() {
        return view('login');
    }
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            session()->flash('message', 'You have successfully logged in');
            return redirect()->route('home');
        }

        session()->flash('error', 'Incorrect login or password!');
        return back()->withInput(); 
    }
    public function showRegister() {
        return view('register');
    }
    public function register(Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(5)],
        ]);

        $user = User::create($validated);
        $user->assignRole('user');

        Auth::login($user);
        $request->session()->regenerate();

        session()->flash('message', 'Registration successful');
        return redirect()->route('home');
    }
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        session()->flash('message', 'You have been logged out');
        return redirect()->route('login');
    }

    private function buildAnalyticsData(int $userId): array
    {
        $now = Carbon::now();
        $weekStart = $now->copy()->startOfWeek();
        $weekEnd = $now->copy()->endOfWeek();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();
        $yearStart = $now->copy()->startOfYear();
        $yearEnd = $now->copy()->endOfYear();

        $weeklyRows = MoodEntry::query()
            ->selectRaw('DAYOFWEEK(entry_date) as day_num, AVG(mood_level) as avg_level')
            ->where('user_id', $userId)
            ->whereBetween('entry_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->groupBy('day_num')
            ->get();

        $weeklyData = array_fill(0, 7, 0);
        foreach ($weeklyRows as $row) {
            $index = ((int) $row->day_num + 5) % 7;
            $weeklyData[$index] = round((float) $row->avg_level, 2);
        }

        $monthlyRows = MoodEntry::query()
            ->selectRaw('WEEK(entry_date, 1) as week_num, AVG(mood_level) as avg_level')
            ->where('user_id', $userId)
            ->whereBetween('entry_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->groupBy('week_num')
            ->orderBy('week_num')
            ->get();

        $monthLabels = [];
        $monthMoodData = [];
        foreach ($monthlyRows as $row) {
            $monthLabels[] = __('lang.week_number', ['number' => count($monthLabels) + 1]);
            $monthMoodData[] = round((float) $row->avg_level, 2);
        }
        if (empty($monthMoodData)) {
            $monthLabels = [__('lang.no_data_short')];
            $monthMoodData = [0];
        }

        $monthMoodDistribution = MoodEntry::query()
            ->select('mood_type', DB::raw('COUNT(*) as total'))
            ->where('user_id', $userId)
            ->whereBetween('entry_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->groupBy('mood_type')
            ->pluck('total', 'mood_type');

        $yearMoodDistribution = MoodEntry::query()
            ->select('mood_type', DB::raw('COUNT(*) as total'))
            ->where('user_id', $userId)
            ->whereBetween('entry_date', [$yearStart->toDateString(), $yearEnd->toDateString()])
            ->groupBy('mood_type')
            ->pluck('total', 'mood_type');

        $moodKeys = ['happy', 'sad', 'angry', 'relaxed', 'anxious'];

        return [
            'weeklyData' => $weeklyData,
            'monthLabels' => $monthLabels,
            'monthMoodData' => $monthMoodData,
            'monthMoodTypes' => array_map(fn ($mood) => __('lang.moods.' . $mood), $moodKeys),
            'monthMoodDistribution' => array_map(fn ($mood) => (int) ($monthMoodDistribution[$mood] ?? 0), $moodKeys),
            'yearMoodTypes' => array_map(fn ($mood) => __('lang.moods.' . $mood), $moodKeys),
            'yearMoodDistribution' => array_map(fn ($mood) => (int) ($yearMoodDistribution[$mood] ?? 0), $moodKeys),
            'totalEntries' => MoodEntry::query()->where('user_id', $userId)->count(),
            'monthlyAverage' => round((float) MoodEntry::query()
                ->where('user_id', $userId)
                ->whereBetween('entry_date', [$monthStart->toDateString(), $monthEnd->toDateString()])
                ->avg('mood_level'), 2),
        ];
    }
}