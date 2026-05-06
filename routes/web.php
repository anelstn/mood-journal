<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MoodEntryController;
use App\Http\Controllers\MailDemoController;
use App\Http\Controllers\LocalizationController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [PageController::class, 'showLogin'])->name('login');
Route::post('/login', [PageController::class, 'login'])->name('login.post');

Route::get('/register', [PageController::class, 'showRegister'])->name('register');
Route::post('/register', [PageController::class, 'register'])->name('register.post');
Route::get('/locale/{locale}', [LocalizationController::class, 'switch'])->name('locale.switch');

Route::middleware('auth')->group(function () {

    Route::get('/home', [PageController::class, 'home'])->name('home');
    Route::get('/statistics', [PageController::class, 'statistics'])
        ->middleware('permission:view_premium_analytics')
        ->name('statistics');
    Route::post('/logout', [PageController::class, 'logout'])->name('logout');
    Route::get('/mail/demo', [MailDemoController::class, 'index'])->name('mail.demo');
    Route::post('/mail/demo', [MailDemoController::class, 'send'])->name('mail.demo.send');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/mood_entries', [MoodEntryController::class, 'index'])
        ->middleware('permission:view_own_mood_entries|view_public_mood_entries|view_psychologist_mood_entries')
        ->name('mood_entries.index');
    Route::get('/mood_entries/create', [MoodEntryController::class, 'create'])
        ->middleware('permission:create_mood_entries')
        ->name('mood_entries.create');
    Route::post('/mood_entries', [MoodEntryController::class, 'store'])
        ->middleware('permission:create_mood_entries')
        ->name('mood_entries.store');
    Route::get('/mood_entries/{mood_entry}', [MoodEntryController::class, 'show'])->name('mood_entries.show');
    Route::get('/mood_entries/{mood_entry}/edit', [MoodEntryController::class, 'edit'])->name('mood_entries.edit');
    Route::put('/mood_entries/{mood_entry}', [MoodEntryController::class, 'update'])->name('mood_entries.update');
    Route::delete('/mood_entries/{mood_entry}', [MoodEntryController::class, 'destroy'])->name('mood_entries.destroy');
    Route::post('/mood_entries/{mood_entry}/reply', [MoodEntryController::class, 'reply'])
        ->name('mood_entries.reply');
    Route::delete('/mood_entries/{mood_entry}/reply/{message}', [MoodEntryController::class, 'deleteReply'])
        ->middleware('permission:delete_own_moderator_replies')
        ->name('mood_entries.reply.delete');
});