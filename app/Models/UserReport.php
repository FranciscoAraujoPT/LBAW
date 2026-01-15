<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserReport extends Model
{
    protected $table = 'user_report';
    public $timestamps = false;

    protected $fillable = [
        'reason',
        'report_date',
        'status',
        'resolved_date',
        'admin_response',
        'id_reporter',
        'id_reported',
    ];

    // User who created the report
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_reporter');
    }

    // User being reported
    public function reported(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_reported');
    }
}
