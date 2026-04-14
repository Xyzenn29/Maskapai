<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'flight_id',
        'passengers',
        'total_price',
        'status',
        'passenger_details',

        // TAMBAHAN PAYMENT (WAJIB)
        'payer_name',
        'payment_method',
        'payment_proof'
    ];

    protected $casts = [
        'passenger_details' => 'array'
    ];

    public function flight()
    {
        return $this->belongsTo(Flight::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generateBookingCode()
    {
        return 'BK' . strtoupper(uniqid());
    }
}

