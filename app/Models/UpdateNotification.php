<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UpdateNotification extends Model
{
    protected $table = 'update_notification';
    public $timestamps = false;

    protected $fillable = [
        'message',
        'date',
        'id_update'
    ];

    public function campaignUpdate(){
        return $this->belongsTo(CampaignUpdate::class, 'id_update');
    }

    public function user(){
        return $this->belongsToMany(User::class,'update_notification_read', 'id_update_notification', 'id_user');
    }
}
