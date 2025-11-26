<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parking extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'total_slots',
    ];

    public function slots()
    {
        return $this->hasMany(ParkingSlot::class);
    }

    // opsional: semua transaksi lewat slot
    public function transactions()
    {
        return $this->hasManyThrough(
            ParkingTransaction::class,
            ParkingSlot::class,
            'parking_id',  // foreign key di parking_slots
            'slot_id',     // foreign key di parking_transactions
            'id',          // local key di parkings
            'id'           // local key di parking_slots
        );
    }
}
