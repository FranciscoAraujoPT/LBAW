<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CommentBlock extends Model
{
    protected $table = 'comment_block';
    public $timestamps = false;

    protected $fillable = [
        'reason',
        'start_date',
        'end_date',
        'is_permanent',
        'id_comment',
        'id_admin',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function comment()
    {
        return $this->belongsTo(Comment::class, 'id_comment');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }
}
