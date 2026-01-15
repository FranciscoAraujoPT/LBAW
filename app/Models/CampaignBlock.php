<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignBlock extends Model
{
    protected $table = 'campaign_block';
    public $timestamps = false;

    protected $fillable = [
        'reason',
        'start_date',
        'end_date',
        'is_permanent',
        'id_campaign',
        'id_admin',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'id_campaign');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }
}
