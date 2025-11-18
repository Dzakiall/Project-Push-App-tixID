<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\softDeletes;

class Movie extends Model
{
    use softDeletes;

    protected $fillable = ['title', 'genre', 'duration', 'description', 'age_rating', 'director', 'poster', 'actived'];

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
