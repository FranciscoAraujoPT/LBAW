<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $table = 'donation';
    public $timestamps = false;

    protected $fillable = [
       'value',
        'date',
        'type',
        'id_campaign',
        'id_user'
    ]; 

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'id_campaign');
    }

}
