<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'user_id',
        'vehicle_id',
        'start_date',
        'end_date',
        'return_date',
        'total_price',
        'status',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'return_date' => 'date',
        'total_price' => 'decimal:2',
    ];

    /**
     * Get the user (borrower) that owns the rental
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the vehicle that is being rented
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
