<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Message;
use App\Models\User;
use App\Models\Service;

class MessageController extends Controller
{
    public function index()
    {
        // Get all conversations for the authenticated user (both sent and received)
        $conversations = Message::where(function($query) {
            $query->where('sender_id', Auth::id())->orWhere('receiver_id', Auth::id());
        })
        ->with(['sender', 'receiver', 'service'])
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy(function($message) {
            // Group messages by the other participant in the conversation
            return $message->sender_id == Auth::id() ? $message->receiver_id : $message->sender_id;
        });

        // Get users involved in conversations
        $users = collect();
        foreach ($conversations as $userId => $messages) {
            $user = User::find($userId);
            if ($user) {
                $users->put($userId, $user);
            }
        }

        return view('messagerie', compact('conversations', 'users'));
    }

    public function show($id)
    {
        // Add logic to get sidebar data (same as index)
        $conversations = Message::where(function($query) {
            $query->where('sender_id', Auth::id())->orWhere('receiver_id', Auth::id());
        })
        ->with(['sender', 'receiver', 'service'])
        ->orderBy('created_at', 'desc')
        ->get()
        ->groupBy(function($message) {
            return $message->sender_id == Auth::id() ? $message->receiver_id : $message->sender_id;
        });

        $users = collect();
        foreach ($conversations as $userId => $msgs) {
            $user = User::find($userId);
            if ($user) {
                $users->put($userId, $user);
            }
        }

        // Get actual messages for this conversation
        $messages = Message::where(function($query) use ($id) {
            $query->where('sender_id', Auth::id())->where('receiver_id', $id)
                  ->orWhere(function($query) use ($id) {
                      $query->where('sender_id', $id)->where('receiver_id', Auth::id());
                  });
        })
        ->with(['sender', 'receiver'])
        ->orderBy('created_at', 'asc')
        ->get();

        $recipient = User::find($id);

        // If no conversation exists yet but we want to contact someone
        if (!$recipient) {
            return redirect()->route(Auth::user()->role === 'prestataire' ? 'prestataire.messages.index' : 'client.messages.index');
        }

        // Add recipient to users if not already there (for new conversations)
        if (!$users->has($id)) {
            $users->put($id, $recipient);
            // Also need an empty entry in conversations to avoid errors in view
            if (!isset($conversations[$id])) {
                $conversations[$id] = collect();
            }
        }

        // Mark messages as read
        Message::where('sender_id', $id)
               ->where('receiver_id', Auth::id())
               ->where('is_read', false)
               ->update(['is_read' => true, 'read_at' => now()]);

        return view('messagerie', compact('messages', 'recipient', 'conversations', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string',
            'service_id' => 'nullable|exists:services,id',
        ]);

        $message = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'service_id' => $request->service_id,
            'content' => $request->content,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'message' => $message->load(['sender', 'receiver']),
                'status' => 'success'
            ]);
        }

        return back()->with('success', 'Message envoyé !');
    }
}