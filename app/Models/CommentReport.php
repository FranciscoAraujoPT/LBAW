<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommentReport extends Model
{
    protected $table = 'comment_report';
    public $timestamps = false;

    protected $fillable = [
        'reason',
        'report_date',
        'status',
        'resolved_date',
        'admin_response',
        'id_reporter',
        'id_comment',
    ];


    // User who created the report
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_reporter');
    }

    // Reported comment
    public function comment(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'id_comment');
    }
}
