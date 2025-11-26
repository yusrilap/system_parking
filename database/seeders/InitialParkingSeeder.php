<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Parking;
use App\Models\ParkingSlot;
use App\Models\ParkingRate;
use App\Models\Vehicle;
use App\Models\ParkingTransaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class InitialParkingSeeder extends Seeder
{
    public function run(): void
    {
        // 1. User akun demo
        $admin = User::firstOrCreate(
            ['email' => 'admin@parking.test'],
            [
                'name' => 'Admin Parking',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $officer = User::firstOrCreate(
            ['email' => 'officer@parking.test'],
            [
                'name' => 'Parking Officer',
                'password' => Hash::make('password'),
                'role' => 'officer',
                'email_verified_at' => now(),
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'user@parking.test'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        // 2. Parking area
        $parking = Parking::firstOrCreate(
            ['name' => 'Parkiran Utama'],
            [
                'location' => 'Gedung A, Lantai Basement',
                'total_slots' => 24,
            ]
        );

        // 3. Generate slot parkir (A01-A12, B01-B12)
        if ($parking->slots()->count() === 0) {
            $rows = ['A', 'B'];
            foreach ($rows as $row) {
                for ($i = 1; $i <= 12; $i++) {
                    $code = $row . str_pad($i, 2, '0', STR_PAD_LEFT);

                    ParkingSlot::create([
                        'parking_id' => $parking->id,
                        'slot_code'  => $code,
                        'status'     => 'available',
                    ]);
                }
            }
        }

        // 4. Tarif parkir
        ParkingRate::firstOrCreate(
            ['vehicle_type' => 'car'],
            ['price_per_hour' => 5000]
        );

        ParkingRate::firstOrCreate(
            ['vehicle_type' => 'motorcycle'],
            ['price_per_hour' => 3000]
        );

        // 5. Kendaraan user
        $car = Vehicle::firstOrCreate(
            ['plate_number' => 'B 1234 ABC'],
            [
                'user_id'      => $user->id,
                'vehicle_type' => 'car',
            ]
        );

        $motor = Vehicle::firstOrCreate(
            ['plate_number' => 'B 5678 XYZ'],
            [
                'user_id'      => $user->id,
                'vehicle_type' => 'motorcycle',
            ]
        );

        // 6. Contoh transaksi aktif (sedang parkir)
        $slotActive = ParkingSlot::where('parking_id', $parking->id)
            ->where('status', 'available')
            ->first();

        if ($slotActive) {
            $slotActive->update(['status' => 'occupied']);

            ParkingTransaction::create([
                'user_id'       => $user->id,
                'vehicle_id'    => $car->id,
                'slot_id'       => $slotActive->id,
                'check_in'      => Carbon::now()->subMinutes(35),
                'check_out'     => null,
                'total_minutes' => null,
                'total_price'   => null,
                'status'        => 'active',
                'qr_code'       => Str::uuid()->toString(),
            ]);
        }

        // 7. Contoh transaksi selesai
        $slotCompleted = ParkingSlot::where('parking_id', $parking->id)
            ->where('id', '!=', optional($slotActive)->id)
            ->first();

        if ($slotCompleted) {
            $checkIn  = Carbon::now()->subHours(3);
            $checkOut = Carbon::now()->subHours(1);

            $minutes = $checkIn->diffInMinutes($checkOut);
            $hours   = ceil($minutes / 60);
            $rate    = ParkingRate::where('vehicle_type', 'motorcycle')->first();
            $price   = $rate ? $hours * $rate->price_per_hour : 0;

            $slotCompleted->update(['status' => 'available']);

            ParkingTransaction::create([
                'user_id'       => $user->id,
                'vehicle_id'    => $motor->id,
                'slot_id'       => $slotCompleted->id,
                'check_in'      => $checkIn,
                'check_out'     => $checkOut,
                'total_minutes' => $minutes,
                'total_price'   => $price,
                'status'        => 'completed',
                'qr_code'       => Str::uuid()->toString(),
            ]);
        }
    }
}
