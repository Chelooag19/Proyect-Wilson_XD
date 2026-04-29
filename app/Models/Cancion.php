<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancion extends Model
{
    protected $table = 'canciones';
    protected $fillable = ['titulo', 'artista'];


    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
