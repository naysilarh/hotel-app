<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Room extends Model
{
    use HasFactory;

    protected $fillable = ['hotel_id', 'room_number', 'type', 'price', 'available'];

    // Relasi: setiap kamar dimiliki oleh 1 hotel
    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }
}

