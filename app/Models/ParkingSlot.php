<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingSlot extends Model
{
    use HasFactory;

    protected $fillable = [
        'parking_id',
        'slot_code',
        'status',
    ];

    public function parking()
    {
        return $this->belongsTo(Parking::class);
    }

    public function transactions()
    {
        return $this->hasMany(ParkingTransaction::class, 'slot_id');
    }

    // helper: cek apakah slot sedang terpakai
    public function activeTransaction()
    {
        return $this->hasOne(ParkingTransaction::class, 'slot_id')
            ->where('status', 'active');
    }
}
