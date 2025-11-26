<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-white">Riwayat Transaksi Parkir</h2>
    </x-slot>

    <div class="py-6 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

        {{-- Filter --}}
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3">
            <input type="text" name="plate" placeholder="Plat nomor"
                value="{{ request('plate') }}"
                class="rounded-lg bg-slate-900 border border-slate-800 text-sm text-slate-100">

            <input type="date" name="from_date" value="{{ request('from_date') }}"
                class="rounded-lg bg-slate-900 border border-slate-800 text-sm text-slate-100">

            <input type="date" name="to_date" value="{{ request('to_date') }}"
                class="rounded-lg bg-slate-900 border border-slate-800 text-sm text-slate-100">

            <select name="status"
                class="rounded-lg bg-slate-900 border border-slate-800 text-sm text-slate-100">
                <option value="">Semua status</option>
                <option value="active" @selected(request('status')==='active')>Active</option>
                <option value="completed" @selected(request('status')==='completed')>Completed</option>
                <option value="cancelled" @selected(request('status')==='cancelled')>Cancelled</option>
            </select>

            <button type="submit"
                class="bg-emerald-500/20 text-emerald-200 border border-emerald-500/40 rounded-lg text-sm">
                Filter
            </button>
        </form>

        {{-- Table --}}
        <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-x-auto">
            <table class="min-w-full text-sm text-slate-100">
                <thead class="text-xs text-slate-400 border-b border-slate-800">
                    <tr>
                        <th class="p-2 text-left">Plat</th>
                        <th class="p-2 text-left">Slot</th>
                        <th class="p-2 text-left">Masuk</th>
                        <th class="p-2 text-left">Keluar</th>
                        <th class="p-2 text-left">Durasi</th>
                        <th class="p-2 text-left">Total</th>
                        <th class="p-2 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($transactions as $tx)
                        <tr>
                            <td class="p-2">{{ $tx->vehicle->plate_number }}</td>
                            <td class="p-2">{{ $tx->slot->slot_code }}</td>
                            <td class="p-2 text-xs">{{ $tx->check_in }}</td>
                            <td class="p-2 text-xs">{{ $tx->check_out ?? '-' }}</td>
                            <td class="p-2 text-xs">{{ $tx->total_minutes ?? '-' }}</td>
                            <td class="p-2 text-xs">
                                {{ $tx->total_price ? 'Rp '.number_format($tx->total_price,0,',','.') : '-' }}
                            </td>
                            <td class="p-2 text-xs">
                                <span class="px-2 py-1 rounded-full text-[11px]
                                    @if($tx->status=='completed') bg-emerald-500/10 text-emerald-200
                                    @elseif($tx->status=='active') bg-amber-500/10 text-amber-200
                                    @else bg-rose-500/10 text-rose-200 @endif">
                                    {{ ucfirst($tx->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-4 text-center text-slate-500">
                                Tidak ada data transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $transactions->links() }}
    </div>
</x-app-layout>
