<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $table = 'campaign';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'small_description',
        'long_description',
        'post_date',
        'expiry_date',
        'goal',
        'raised',
        'status',
        'id_user'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'campaign_category', 'id_campaign', 'id_category');
    }

    public function media()
    {
        return $this->hasMany(CampaignMedia::class, 'id_campaign');
    }

    public function updates()
    {
        return $this->hasMany(CampaignUpdate::class, 'id_campaign');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'id_campaign')
            ->where('status', 'Visible')
            ->orderBy('id', 'desc');
    }

    public function commentsAdmin()
    {
        return $this->hasMany(Comment::class, 'id_campaign')
            ->orderBy('id', 'desc');
    }

    public function donations()
    {
        return $this->hasMany(Donation::class, 'id_campaign')
            ->orderBy('id', 'desc');
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'follower', 'id_campaign', 'id_user');
    }

    public function blocks()
    {
        return $this->hasMany(CampaignBlock::class, 'id_campaign');
    }
}
