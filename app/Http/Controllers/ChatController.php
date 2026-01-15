<?php

namespace App\Http\Controllers;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Events\MessageSent;

class ChatController extends Controller
{
    public function myChats()
    {
        $chats = Auth::user()->chats()
            ->select('id')
            ->with(['users' => function($query) {
                $query->select('users.id', 'username', 'profile_picture'); 
            }])
            ->get();

        // Remove o pivot do nível do Chat e de cada User dentro do Chat
        $chats->each(function ($chat) {
            $chat->makeHidden('pivot');
            $chat->users->each->makeHidden('pivot');
        });
        return response()->json($chats);
    }

    public function getMessages(Chat $chat)
    {
        if (!$chat->users()->where('users.id', Auth::id())->exists()) {
            return response()->json(['error' => 'Não tens permissão para ver este chat.'], 403);
        }
        $messages = $chat->messages()
            ->with(['sender' => function($query) {
                $query->select('id', 'username'); 
            }])
            ->orderBy('date', 'asc') // Ordena pela tua coluna personalizada
            ->get();
        
        return response()->json($chat->messages);
      
    }

    public function index()
    {
        return view('pages.message');
    }

    public function create(User $user){
        $authId = auth()->id();
        $targetId = $user->id;
        if ($authId === $targetId) {
            return redirect()->back()->with('error', 'Não podes iniciar um chat contigo próprio.');
        }
        $chat = Chat::whereHas('users', function ($q) use ($authId) {
            $q->where('users.id', $authId);
        })->whereHas('users', function ($q) use ($targetId) {
            $q->where('users.id', $targetId);
        })->first();

        if (!$chat) {
            $chat = Chat::create();
            $chat->users()->attach([$authId, $targetId]);
        }

        return redirect()->route('chats.index', ['select' => $chat->id]);
    }
}


