<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code',
        'user_id',
        'flight_id',
        'passengers',
        'total_price',
        'status',
        'passenger_details',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'passenger_details' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    public static function generateBookingCode()
    {
        return 'BK' . strtoupper(substr(md5(uniqid()), 0, 8));
    }
}
