<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['title', 'type', 'description', 'capacity'];

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}