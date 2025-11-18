<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    use SoftDeletes; // mengaktifkan soft delete

    protected $fillable = ['name', 'location'];

    // relasi one-to-many (1 cinema punya banyak schedule)
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
