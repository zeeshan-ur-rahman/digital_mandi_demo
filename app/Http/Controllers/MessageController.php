<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $targetRole = $user->role === 'farmer' ? 'buyer' : 'farmer';
        $contacts = User::where('role', $targetRole)->where('account_status', 'active')->orderBy('full_name')->get();
        $contact = $request->filled('user') ? $contacts->firstWhere('user_id', $request->integer('user')) : $contacts->first();
        $messages = collect();

        if ($contact) {
            $messages = Message::where(function ($query) use ($user, $contact) {
                $query->where('sender_id', $user->user_id)->where('receiver_id', $contact->user_id);
            })->orWhere(function ($query) use ($user, $contact) {
                $query->where('sender_id', $contact->user_id)->where('receiver_id', $user->user_id);
            })->orderBy('message_id')->get();
            Message::where('sender_id', $contact->user_id)->where('receiver_id', $user->user_id)->update(['is_read' => true]);
        }

        return view('messages.index', compact('contacts', 'contact', 'messages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'receiver_id' => ['required', 'exists:users,user_id'],
            'message_text' => ['required', 'string', 'max:2000'],
            'share_contact' => ['nullable', 'boolean'],
        ]);
        $sender = $request->user();
        $receiver = User::findOrFail($data['receiver_id']);
        abort_unless(in_array($sender->role, ['buyer', 'farmer'], true) && in_array($receiver->role, ['buyer', 'farmer'], true) && $sender->role !== $receiver->role && $receiver->account_status === 'active', 403);

        $message = trim($data['message_text']);
        if ($request->boolean('share_contact')) {
            $message .= "\n\nContact shared: ".$sender->mobile.' ('.$sender->city.')';
        }
        Message::create(['sender_id' => $sender->user_id, 'receiver_id' => $receiver->user_id, 'message_text' => $message]);
        Notification::create(['user_id' => $receiver->user_id, 'message' => 'New message from '.$sender->full_name.'.']);

        return redirect()->route('messages.index', ['user' => $receiver->user_id])->with('success', 'Message sent.');
    }
}
