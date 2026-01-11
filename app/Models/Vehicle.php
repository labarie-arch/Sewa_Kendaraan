<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'vehicle_type_id',
        'name',
        'plate_number',
        'image',
        'photo',  // Added for controller compatibility
        'stock',
        'daily_price',
        'daily_rate',  // Added for controller compatibility
        'is_active',
    ];

    protected $casts = [
        'daily_price' => 'decimal:2',
        'daily_rate' => 'decimal:2',  // Added for controller compatibility
        'is_active' => 'boolean',
        'stock' => 'integer',
    ];

    /**
     * Get the vehicle type that owns the vehicle
     */
    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class);
    }

    /**
     * Get all rentals for this vehicle
     */
    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}
