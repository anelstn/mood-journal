<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MoodEntry;
use App\Models\MoodEntryMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class PageController extends Controller {
    public function home() {
        $adminStats = null;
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

        return view('home', compact('adminStats'));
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
}