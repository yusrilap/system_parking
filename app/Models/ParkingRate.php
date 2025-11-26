<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingRate extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_type',
        'price_per_hour',
    ];

    // helper: ambil rate berdasarkan jenis kendaraan
    public static function forVehicleType(string $vehicleType): ?self
    {
        return static::where('vehicle_type', $vehicleType)->first();
    }
}
