<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignMedia extends Model
{
    protected $table = 'campaign_media';

    protected $fillable = [
        'media',
        'id_campaign'
    ];

    public $timestamps = false;

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'id_campaign');
    }

}