<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParkingTransaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = ParkingTransaction::with(['vehicle','slot','user'])
                    ->orderByDesc('check_in');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('check_in', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('check_in', '<=', $request->to_date);
        }

        if ($request->filled('plate')) {
            $query->whereHas('vehicle', function($q) use ($request) {
                $q->where('plate_number', 'like', '%'.$request->plate.'%');
            });
        }

        $transactions = $query->paginate(10)->withQueryString();

        return view('admin.transactions.index', compact('transactions'));
    }
}
