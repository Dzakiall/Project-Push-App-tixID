<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // Tambahkan ini
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Import dengan huruf besar S dan D

class Schedule extends Model
{
    use HasFactory, SoftDeletes; // Gunakan SoftDeletes (huruf besar), dan tambahkan HasFactory juga

    protected $fillable = ['cinema_id', 'movie_id', 'hours', 'price'];

    protected $casts = [
        // Agar format data yang disimpan array, bukan JSON string
        'hours' => 'array',
    ];

    public function cinema()
    {
        // Karena schedules punya FK cinema_id → belongsTo
        return $this->belongsTo(Cinema::class);
    }

    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
