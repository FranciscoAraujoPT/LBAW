<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $table = 'chat_message';
    public $timestamps = false;

    protected $fillable = [
        'text',
        'date',
        'id_user',
        'id_chat'
    ]; 
    protected $casts = [
        'date' => 'datetime',
    ];
    public function sender(){
        return $this->belongsTo(User::class, 'id_user');
    }

    public function chat()
    {
        return $this->belongsTo(Chat::class, 'id_chat');
    }
    
    
}
