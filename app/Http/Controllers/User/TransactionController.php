<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ParkingTransaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = ParkingTransaction::where('user_id', auth()->id())
            ->with(['vehicle', 'slot'])
            ->orderByDesc('check_in')
            ->paginate(10);

        return view('user.transactions.index', compact('transactions'));
    }
}
