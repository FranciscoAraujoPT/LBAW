<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DonationNotification extends Model
{
    protected $table = 'donation_notification';
    public $timestamps = false;

    protected $fillable = [
        'message',
        'date',
        'id_donation'
    ];

    public function donation(){
        return $this->belongsTo(Donation::Class, 'id_donation')->with('campaign');
    }

    public function user(){
        return $this->belongsToMany(User::class,'donation_notification_read','id_donation_notification', 'id_user');
    }
}
