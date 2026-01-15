<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    // Disable default created_at and updated_at timestamps for this model.
    public $timestamps = false;
    protected $table = 'admin';

    protected $fillable = [
        'id_user'
    ];


    public function rel_user(){
        return $this->hasOne(User::class);
    }


    
}