<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempMedia extends Model
{
    //
    protected $table = 'temp_media';

    protected $fillable = ['path', 'original_name', 'id_user'];

    public $timestamps = false;

    public function user(){
        return $this->belongsTo(User::class, 'id_user');
    }

}
