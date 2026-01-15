<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Chat;


Broadcast::channel('chat.{chatId}', function ($user, $chatId) {
    return Chat::where('id', $chatId)
        ->whereHas('users', function($query) use ($user) {
            $query->where('users.id', $user->id);
        })->exists();
});

Broadcast::channel('notifications.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});