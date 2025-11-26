<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-white">
                    Parkir Aktif
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Daftar kendaraan yang saat ini masih berada di area parkir.
                </p>
            </div>
            <a href="{{ route('officer.parking.checkin') }}"
               class="px-3 py-2 rounded-lg bg-emerald-500/20 border border-emerald-500/40 text-emerald-200 text-xs hover:bg-emerald-500/30">
                + Parkir Masuk
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8">

        @if (session('success'))
            <div class="mb-4 text-xs text-emerald-300 bg-emerald-500/10 border border-emerald-500/40 rounded-lg p-3">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 text-xs text-rose-300 bg-rose-500/10 border border-rose-500/40 rounded-lg p-3">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
            <table class="w-full text-sm text-slate-100">
                <thead>
                    <tr class="text-xs text-slate-400 border-b border-slate-800">
                        <th class="text-left py-2">Plat</th>
                        <th class="text-left py-2">Jenis</th>
                        <th class="text-left py-2">Slot</th>
                        <th class="text-left py-2">Masuk</th>
                        <th class="text-left py-2">Durasi (mnt)</th>
                        <th class="text-left py-2">QR Code</th>
                        <th class="text-left py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse ($activeTransactions as $tx)
                        <tr>
                            <td class="py-2">
                                {{ $tx->vehicle->plate_number ?? '-' }}
                            </td>
                            <td class="py-2">
                                {{ $tx->vehicle->vehicle_type === 'car' ? 'Mobil' : 'Motor' }}
                            </td>
                            <td class="py-2">
                                {{ $tx->slot->slot_code ?? '-' }}
                            </td>
                            <td class="py-2 text-xs">
                                {{ $tx->check_in->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-2 text-xs">
                                {{ now()->diffInMinutes($tx->check_in) }}
                            </td>
                            <td class="py-2 text-[11px] text-slate-400 max-w-[180px] truncate">
                                {{ $tx->qr_code }}
                            </td>
                            <td class="py-2">
                                <form method="POST" action="{{ route('officer.parking.checkout', $tx->id) }}"
                                    onsubmit="return confirm('Selesaikan parkir untuk {{ $tx->vehicle->plate_number ?? '-' }}?');">
                                    @csrf
                                    <button type="submit"
                                        class="px-3 py-1 rounded-lg bg-emerald-500/20 border border-emerald-500/40 text-emerald-200 text-xs hover:bg-emerald-500/30">
                                        Selesaikan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-xs text-slate-500">
                                Belum ada kendaraan yang sedang parkir.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>
</x-app-layout>
