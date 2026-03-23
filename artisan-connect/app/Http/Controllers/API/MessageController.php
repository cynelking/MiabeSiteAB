<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function thread(Request $request, User $user)
    {
        $auth = $request->user();

        $messages = Message::query()
            ->where(function ($q) use ($auth, $user) {
                $q->where('sender_id', $auth->id)->where('receiver_id', $user->id);
            })
            ->orWhere(function ($q) use ($auth, $user) {
                $q->where('sender_id', $user->id)->where('receiver_id', $auth->id);
            })
            ->orderBy('id')
            ->paginate(30);

        return response()->json($messages);
    }

    public function send(Request $request, User $user)
    {
        $data = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $message = Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $user->id,
            'body' => $data['body'],
        ]);

        return response()->json(['message' => $message->load(['sender', 'receiver'])], 201);
    }

    public function markRead(Request $request, User $user)
    {
        $auth = $request->user();

        Message::query()
            ->where('sender_id', $user->id)
            ->where('receiver_id', $auth->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['message' => 'OK']);
    }
}

