<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $table = 'chat';
    public $timestamps = false;

    protected $fillable = [];

    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'id_chat');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_chat', 'id_chat', 'id_user');
    }

}
