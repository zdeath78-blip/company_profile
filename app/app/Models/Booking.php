<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Booking extends Model
{
    // Allow mass assignment for booking fields
    protected $fillable = [
        'user_id',
        'booking_date',
        'booking_time',
        'jumlah_orang',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
