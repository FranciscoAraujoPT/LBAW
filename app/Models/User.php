<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    public $timestamps = false;

    protected $primaryKey = 'id';

    protected $fillable = [
        'username',
        'email',
        'password',
        'registration_date',
        'bio',
        'nationality',
        'profile_picture',
        'status',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'pivot',
    ];

    protected $casts = [
        'registration_date' => 'date',
        'status' => 'string',
    ];

    /**
     * User has many cards
     */
    public function campaigns(): HasMany
    {
        return $this->hasMany(Campaign::class, 'id_user', 'id');
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->status === 'Active';
    }

    public function admin()
    {
        return $this->hasOne(Admin::class, 'id_user');
    }

    public function ownCampaigns(): HasMany
    {
        return $this->hasMany(Campaign::class, 'id_user')->orderBy('post_date', 'desc');
    }

    public function followingCampaigns()
    {
        return $this->belongsToMany(Campaign::class, 'follower', 'id_user', 'id_campaign')->orderBy('expiry_date', 'desc');
    }

    public function blocks()
    {
        return $this->hasMany(UserBlock::class, 'id_user');
    }

    public function chats()
    {
        return $this->belongsToMany(Chat::class, 'user_chat', 'id_user', 'id_chat');
    }

    public function commentNotifications(){
        return $this->belongsToMany(CommentNotification::class, 'comment_notification_read', 'id_user', 'id_comment_notification')->with('comment')->withPivot('id_comment_notification')->wherePivot('is_read', false);
    }

    public function donationNotifications(){
        return $this->belongsToMany(DonationNotification::class, 'donation_notification_read', 'id_user', 'id_donation_notification')->with('donation')->withPivot('id_donation_notification')->wherePivot('is_read', false);
    }

    public function updateNotifications()
    {
        return $this->belongsToMany(UpdateNotification::class, 'update_notification_read', 'id_user', 'id_update_notification')->with('campaignUpdate')->withPivot('id_update_notification')->wherePivot('is_read', false);
    }


}
