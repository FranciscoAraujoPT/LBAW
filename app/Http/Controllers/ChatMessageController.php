<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Chat;        
use App\Models\ChatMessage;  
use App\Events\MessageSent;
use Illuminate\Support\Facades\Auth; 

class ChatMessageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_chat' => 'required|exists:chat,id',
            'text' => 'required|string',
        ]);
        $chat = Chat::findOrFail($request->id_chat);

        if (!$chat->users()->where('users.id', auth()->id())->exists()) {
            return response()->json(['error' => 'Não tens permissão para enviar mensagens neste chat.'], 403);
        }

        $message = ChatMessage::create([
            'text' => $request->text,
            'id_chat' => $chat->id,
            'id_user' => auth()->id(),
            'date' => now()->subSeconds(2), 
        ]);

        broadcast(new MessageSent($message))->toOthers();
        
        return response()->json($message);
    }
}
