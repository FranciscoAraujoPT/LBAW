<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignReport extends Model
{
    protected $table = 'campaign_report';
    public $timestamps = false;

    protected $fillable = [
        'reason',
        'report_date',
        'status',
        'resolved_date',
        'admin_response',
        'id_reporter',
        'id_campaign',
    ];

    // User who created the report
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_reporter');
    }

    // Reported campaign
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class, 'id_campaign');
    }
}
