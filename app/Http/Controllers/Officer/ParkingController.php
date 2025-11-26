<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\Parking;
use App\Models\ParkingSlot;
use App\Models\ParkingRate;
use App\Models\ParkingTransaction;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ParkingController extends Controller
{
    // Form parkir masuk
    public function create()
    {
        // untuk sekarang kita pakai satu parkiran dulu
        $parking = Parking::first();

        if (!$parking) {
            abort(500, 'Belum ada data parkiran. Jalankan seeder dulu.');
        }

        $availableSlots = ParkingSlot::where('parking_id', $parking->id)
            ->where('status', 'available')
            ->orderBy('slot_code')
            ->get();

        return view('officer.parking.checkin', compact('parking', 'availableSlots'));
    }

    // Proses parkir masuk
    public function store(Request $request)
    {
        $request->validate([
            'plate_number'  => 'required|string|max:20',
            'vehicle_type'  => 'required|in:car,motorcycle',
            'slot_id'       => 'required|exists:parking_slots,id',
        ]);

        $slot = ParkingSlot::findOrFail($request->slot_id);

        if ($slot->status !== 'available') {
            return back()->withErrors([
                'slot_id' => 'Slot ini sudah tidak tersedia.',
            ])->withInput();
        }

        // Cari user biasa untuk di-attach ke vehicle
        $user = User::where('role', 'user')->first();

        if (!$user) {
            // fallback, bikin user default
            $user = User::create([
                'name' => 'Guest User',
                'email' => 'guest_'.Str::random(8).'@parking.test',
                'password' => bcrypt('password'),
                'role' => 'user',
            ]);
        }

        // Cari atau buat kendaraan berdasarkan plat
        $vehicle = Vehicle::firstOrCreate(
            ['plate_number' => $request->plate_number],
            [
                'user_id'      => $user->id,
                'vehicle_type' => $request->vehicle_type,
            ]
        );

        // Buat transaksi parkir
        $transaction = ParkingTransaction::create([
            'user_id'       => $vehicle->user_id,
            'vehicle_id'    => $vehicle->id,
            'slot_id'       => $slot->id,
            'check_in'      => Carbon::now(),
            'check_out'     => null,
            'total_minutes' => null,
            'total_price'   => null,
            'status'        => 'active',
            'qr_code'       => Str::uuid()->toString(),
        ]);

        // Update status slot
        $slot->update(['status' => 'occupied']);

        return redirect()
            ->route('officer.parking.active')
            ->with('success', 'Parkir masuk berhasil dibuat untuk plat '.$vehicle->plate_number);
    }

    // List parkir aktif (yang masih di dalam)
    public function active()
    {
        $activeTransactions = ParkingTransaction::with(['vehicle', 'slot'])
            ->where('status', 'active')
            ->orderByDesc('check_in')
            ->get();

        return view('officer.parking.active', compact('activeTransactions'));
    }

    public function checkout(ParkingTransaction $transaction)
    {
        if ($transaction->status !== 'active') {
            return redirect()
                ->route('officer.parking.active')
                ->with('error', 'Transaksi ini sudah tidak aktif.');
        }

        $checkOut = Carbon::now();
        $checkIn  = $transaction->check_in;

        $minutes = $checkIn->diffInMinutes($checkOut);
        if ($minutes <= 0) {
            $minutes = 1;
        }

        // hitung jam dibulatkan ke atas
        $hours = (int) ceil($minutes / 60);

        // cari tarif sesuai jenis kendaraan
        $rate = ParkingRate::where('vehicle_type', $transaction->vehicle->vehicle_type)->first();

        $pricePerHour = $rate?->price_per_hour ?? 0;
        $totalPrice   = $hours * $pricePerHour;

        // update transaksi
        $transaction->update([
            'check_out'     => $checkOut,
            'total_minutes' => $minutes,
            'total_price'   => $totalPrice,
            'status'        => 'completed',
        ]);

        // kosongkan slot
        if ($transaction->slot) {
            $transaction->slot->update(['status' => 'available']);
        }

        return redirect()
            ->route('officer.parking.active')
            ->with('success', 'Parkir untuk '.$transaction->vehicle->plate_number.' telah diselesaikan. Total: Rp '.number_format($totalPrice, 0, ',', '.'));
    }

    public function slots()
    {
        $parking = Parking::with('slots')->first();

        if (!$parking) {
            abort(500, 'Belum ada data parkiran. Jalankan seeder dulu.');
        }

        // urutkan slot berdasarkan kode (A01, A02, dst)
        $slots = $parking->slots->sortBy('slot_code');

        return view('officer.parking.slots', compact('parking', 'slots'));
    }

    

}
