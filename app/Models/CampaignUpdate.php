<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignUpdate extends Model
{
    protected $table = "campaign_update";

    protected $fillable = [
        'title',
        'description',
        'id_user',
        'id_campaign',
        'date'
    ];

    public $timestamps = false;

    public function campaign(){
        return $this->belongsTo(Campaign::class, 'id_campaign');
    }

    //public function user(){
        //return $this->belongsTo(User::class, 'id_user');
    //}
}
