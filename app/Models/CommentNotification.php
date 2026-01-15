<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentNotification extends Model
{
    protected $table = 'comment_notification';
    public $timestamps = false;

    protected $fillable = [
        'message',
        'date',
        'id_comment'
    ];

    public function comment(){
        return $this->belongsTo(Comment::Class, 'id_comment');
    }
    
    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'id_campaign');
    }

    public function user(){
        return $this->belongsToMany(User::class,'comment_notification_read','id_comment_notification', 'id_user');
    }
}
