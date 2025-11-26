<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parking;
use App\Models\ParkingSlot;
use App\Models\ParkingTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $parking = Parking::with('slots')->first();

        $totalSlots     = ParkingSlot::count();
        $occupiedSlots  = ParkingSlot::where('status', 'occupied')->count();
        $availableSlots = ParkingSlot::where('status', 'available')->count();

        $activeTransactions = ParkingTransaction::where('status', 'active')->count();
        $completedToday    = ParkingTransaction::whereDate('check_out', today())->count();
        $totalRevenueToday = ParkingTransaction::whereDate('check_out', today())->sum('total_price');

        $recentTransactions = ParkingTransaction::with(['vehicle', 'slot'])
            ->orderByDesc('id')
            ->limit(10)
            ->get();

        // =========================
        // DATA GRAFIK
        // =========================

        // 1. Transaksi per hari (7 hari terakhir)
        $transactionsPerDay = ParkingTransaction::select(
                DB::raw('DATE(check_in) as date'),
                DB::raw('count(*) as total')
            )
            ->where('check_in', '>=', Carbon::now()->subDays(6))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 2. Distribusi status
        $statusStats = ParkingTransaction::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        // 3. Pendapatan per hari (7 hari terakhir)
        $revenuePerDay = ParkingTransaction::select(
                DB::raw('DATE(check_out) as date'),
                DB::raw('SUM(total_price) as total')
            )
            ->whereNotNull('check_out')
            ->where('check_out', '>=', Carbon::now()->subDays(6))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.dashboard', compact(
            'parking',
            'totalSlots',
            'occupiedSlots',
            'availableSlots',
            'activeTransactions',
            'completedToday',
            'totalRevenueToday',
            'recentTransactions',
            'transactionsPerDay',
            'statusStats',
            'revenuePerDay'
        ));
    }

}
