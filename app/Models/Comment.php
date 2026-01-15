<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $table = 'comment';
    public $timestamps = false;

    protected $fillable = [
        'text',
        'date',
        'status',
        'id_campaign',
        'id_user'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'id_campaign');
    }

    public function blocks()
    {
        return $this->hasMany(CommentBlock::class, 'id_comment');
    }
}
