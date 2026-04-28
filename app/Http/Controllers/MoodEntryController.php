<?php

namespace App\Http\Controllers;

use App\Mail\ModeratorReplyMail;
use App\Models\MoodEntry;
use App\Models\MoodEntryMessage;
use Throwable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MoodEntryController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', MoodEntry::class);

        $user = Auth::user();
        $query = MoodEntry::query()->with(['user'])->latest();
        if ($user->can('view_psychologist_mood_entries')) {
            $query->where('visibility', 'psychologist');
        } else {
            $query->where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if ($user->can('view_public_mood_entries')) {
                    $q->orWhere('visibility', 'public');
                }
            });
        }

        $entries = $query->get();
        $premiumStats = null;
        if ($user->can('view_premium_analytics')) {
            $baseQuery = MoodEntry::query()->where('user_id', $user->id);
            $premiumStats = [
                'entries_count' => (clone $baseQuery)->count(),
                'avg_level' => round((float) (clone $baseQuery)->avg('mood_level'), 2),
                'best_mood_days' => (clone $baseQuery)->where('mood_level', '>=', 4)->count(),
            ];
        }

        return view('mood_entries.index', compact('entries', 'premiumStats'));
    }

    public function create()
    {
        $this->authorize('create', MoodEntry::class);
        return view('mood_entries.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', MoodEntry::class);

        $validated = $request->validate([
            'mood_type'   => 'required|string',
            'mood_level'  => 'required|integer|min:1|max:5',
            'note'        => 'nullable|string',
            'attachment'  => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'entry_date'  => 'required|date',
            'visibility'  => 'required|string|in:private,psychologist,public',
        ]);

        if ($request->hasFile('attachment')) {
            $validated['attachment_path'] = $request->file('attachment')->store('uploads', 'public');
        }

        $validated['user_id'] = Auth::id();
        MoodEntry::create($validated);

        return redirect()->route('mood_entries.index')
                         ->with('success', 'Entry added!');
    }

    public function show(MoodEntry $moodEntry)
    {
        $this->authorize('view', $moodEntry);
        $moodEntry->load(['user', 'messages.user']);
        return view('mood_entries.show', compact('moodEntry'));
    }

    public function edit(MoodEntry $moodEntry)
    {
        $this->authorize('update', $moodEntry);
        return view('mood_entries.edit', compact('moodEntry'));
    }

    public function update(Request $request, MoodEntry $moodEntry)
    {
        $this->authorize('update', $moodEntry);

        $validated = $request->validate([
            'mood_type'   => 'required|string',
            'mood_level'  => 'required|integer|min:1|max:5',
            'note'        => 'nullable|string',
            'attachment'  => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'entry_date'  => 'required|date',
            'visibility'  => 'required|string|in:private,psychologist,public',
        ]);

        if ($request->hasFile('attachment')) {
            if ($moodEntry->attachment_path) {
                Storage::disk('public')->delete($moodEntry->attachment_path);
            }
            $validated['attachment_path'] = $request->file('attachment')->store('uploads', 'public');
        }

        $moodEntry->update($validated);

        return redirect()->route('mood_entries.index')
                         ->with('success', 'Entry updated!');
    }

    public function destroy(MoodEntry $moodEntry)
    {
        $this->authorize('delete', $moodEntry);
        if ($moodEntry->attachment_path) {
            Storage::disk('public')->delete($moodEntry->attachment_path);
        }
        $moodEntry->delete();
        return redirect()->route('mood_entries.index')
                         ->with('success', 'Entry deleted!');
    }

    public function reply(Request $request, MoodEntry $moodEntry)
    {
        $this->authorize('view', $moodEntry);
        if ($moodEntry->visibility !== 'psychologist') {
            return redirect()->route('mood_entries.show', $moodEntry)->with('error', 'Dialogue is available only for entries marked "Show psychologist".');
        }

        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $user = Auth::user();
        $isOwner = (int) $moodEntry->user_id === (int) $user->id;
        $isModerator = $user->can('comment_on_mood_entries');
        abort_unless($isOwner || $isModerator, 403);

        $message = MoodEntryMessage::create([
            'mood_entry_id' => $moodEntry->id,
            'user_id' => $user->id,
            'message' => $request->input('message'),
        ]);

        $recipient = $this->extractEmailAddress($moodEntry->user?->email);
        if ($isModerator && $recipient) {
            try {
                Mail::to($recipient)->send(new ModeratorReplyMail($moodEntry, $message));
            } catch (Throwable $e) {
                report($e);
            }
        }

        return redirect()->route('mood_entries.show', $moodEntry)
            ->with('success', 'Message has been saved.');
    }

    public function deleteReply(MoodEntry $moodEntry, MoodEntryMessage $message)
    {
        $this->authorize('view', $moodEntry);
        abort_unless((int) $message->mood_entry_id === (int) $moodEntry->id, 404);
        abort_unless(Auth::user()->can('delete_own_moderator_replies'), 403);
        abort_unless((int) $message->user_id === (int) Auth::id(), 403);

        $message->delete();

        return redirect()->route('mood_entries.show', $moodEntry)->with('success', 'Your reply has been deleted.');
    }

    private function extractEmailAddress(?string $rawEmail): ?string
    {
        if (!$rawEmail) {
            return null;
        }

        if (filter_var($rawEmail, FILTER_VALIDATE_EMAIL)) {
            return $rawEmail;
        }

        if (preg_match('/mailto:([^)\s>]+)/i', $rawEmail, $matches)) {
            $candidate = trim($matches[1]);
            return filter_var($candidate, FILTER_VALIDATE_EMAIL) ? $candidate : null;
        }

        if (preg_match('/([A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,})/i', $rawEmail, $matches)) {
            $candidate = trim($matches[1]);
            return filter_var($candidate, FILTER_VALIDATE_EMAIL) ? $candidate : null;
        }

        return null;
    }
}