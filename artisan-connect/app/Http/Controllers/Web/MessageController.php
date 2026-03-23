<?php

namespace App\Http\Controllers\Web;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use App\Notifications\InAppNotification;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request, ?User $user = null)
    {
        $auth = $request->user();

        $messagePairs = Message::query()
            ->where('sender_id', $auth->id)
            ->orWhere('receiver_id', $auth->id)
            ->latest('id')
            ->get();

        $contactIds = $messagePairs
            ->map(fn (Message $message) => $message->sender_id === $auth->id ? $message->receiver_id : $message->sender_id)
            ->unique()
            ->values();

        $contacts = User::query()
            ->whereIn('id', $contactIds)
            ->orderBy('name')
            ->get()
            ->sortByDesc(function (User $contact) use ($messagePairs, $auth) {
                return optional(
                    $messagePairs->first(fn (Message $message) => in_array($contact->id, [$message->sender_id, $message->receiver_id], true))
                )->id ?? 0;
            })
            ->values();

        $directory = User::query()
            ->where('id', '!=', $auth->id)
            ->whereIn('role', [UserRole::Artisan->value, UserRole::Vendor->value, UserRole::Admin->value])
            ->orderBy('name')
            ->take(12)
            ->get();

        $activeContact = $user;

        if (!$activeContact && $contacts->isNotEmpty()) {
            $activeContact = $contacts->first();
        }

        if (!$activeContact && $directory->isNotEmpty()) {
            $activeContact = $directory->first();
        }

        $thread = collect();

        if ($activeContact) {
            $thread = Message::query()
                ->with(['sender', 'receiver'])
                ->where(function ($query) use ($auth, $activeContact) {
                    $query->where('sender_id', $auth->id)->where('receiver_id', $activeContact->id);
                })
                ->orWhere(function ($query) use ($auth, $activeContact) {
                    $query->where('sender_id', $activeContact->id)->where('receiver_id', $auth->id);
                })
                ->orderBy('id')
                ->get();

            Message::query()
                ->where('sender_id', $activeContact->id)
                ->where('receiver_id', $auth->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        return view('messages.index', compact('contacts', 'directory', 'activeContact', 'thread'));
    }

    public function send(Request $request, User $user)
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $user->id,
            'body' => $data['body'],
        ]);

        $user->notify(new InAppNotification(
            'Nouveau message',
            $request->user()->name . ' vous a envoye un message.',
            route('messages.show', $request->user()),
            'message'
        ));

        return redirect()->route('messages.show', $user)->with('status', 'Message envoyé.');
    }
}
