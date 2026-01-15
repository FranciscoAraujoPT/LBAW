<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'category';
    public $timestamps = false;

    protected $fillable = ['name'];

    public function campaigns()
    {
        return $this->belongsToMany(Campaign::class, 'campaign_category', 'id_category', 'id_campaign');
    }
}
