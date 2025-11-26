<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs uppercase tracking-[0.25em] text-emerald-400">
                Admin
            </p>
            <h2 class="text-xl font-semibold text-slate-50 leading-tight">
                Dashboard Admin Parking
            </h2>
            <p class="text-xs text-slate-400 mt-1">
                Ringkasan kondisi parkiran dan transaksi terbaru.
            </p>
        </div>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

        {{-- Kartu ringkasan --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-slate-900/80 border border-slate-800 rounded-xl p-4">
                <p class="text-[11px] text-slate-400 mb-1">Total Slot</p>
                <p class="text-2xl font-semibold text-slate-50">{{ $totalSlots }}</p>
                <p class="text-[11px] text-slate-500 mt-1">
                    Tersedia: <span class="text-emerald-300">{{ $availableSlots }}</span>,
                    Terisi: <span class="text-rose-300">{{ $occupiedSlots }}</span>
                </p>
            </div>

            <div class="bg-slate-900/80 border border-slate-800 rounded-xl p-4">
                <p class="text-[11px] text-slate-400 mb-1">Parkir Aktif</p>
                <p class="text-2xl font-semibold text-emerald-400">{{ $activeTransactions }}</p>
                <p class="text-[11px] text-slate-500 mt-1">
                    Kendaraan yang saat ini masih di dalam area parkir.
                </p>
            </div>

            <div class="bg-slate-900/80 border border-slate-800 rounded-xl p-4">
                <p class="text-[11px] text-slate-400 mb-1">Pendapatan Hari Ini</p>
                <p class="text-2xl font-semibold text-sky-400">
                    Rp {{ number_format($totalRevenueToday, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-500 mt-1">
                    {{ $completedToday }} transaksi selesai hari ini.
                </p>
            </div>
        </div>

        {{-- Grafik --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 h-[260px] flex flex-col">
                <h3 class="text-sm font-semibold text-slate-200 mb-2">
                    Transaksi 7 Hari Terakhir
                </h3>
                <div class="flex-grow">
                    <canvas id="transactionChart"></canvas>
                </div>
            </div>

            <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 h-[220px] flex flex-col">
                <h3 class="text-sm font-semibold text-slate-200 mb-2 text-center">
                    Distribusi Status
                </h3>

                <div class="flex flex-1 items-center justify-center">
                    <div class="w-[150px] h-[150px]">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>


            <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 h-[260px] flex flex-col">
                <h3 class="text-sm font-semibold text-slate-200 mb-2">
                    Pendapatan 7 Hari Terakhir
                </h3>
                <div class="flex-grow">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

        </div>



        {{-- Tabel transaksi terbaru --}}
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-semibold text-slate-200">
                    Transaksi Terbaru
                </h3>
                <p class="text-[11px] text-slate-400">
                    Menampilkan 10 transaksi terakhir.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-slate-100">
                    <thead>
                        <tr class="text-xs text-slate-400 border-b border-slate-800">
                            <th class="text-left py-2 pr-3">Plat</th>
                            <th class="text-left py-2 pr-3">Jenis</th>
                            <th class="text-left py-2 pr-3">Slot</th>
                            <th class="text-left py-2 pr-3">Masuk</th>
                            <th class="text-left py-2 pr-3">Keluar</th>
                            <th class="text-left py-2 pr-3">Durasi (mnt)</th>
                            <th class="text-left py-2 pr-3">Total</th>
                            <th class="text-left py-2 pr-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        @forelse ($recentTransactions as $tx)
                            <tr>
                                <td class="py-2 pr-3">
                                    {{ $tx->vehicle->plate_number ?? '-' }}
                                </td>
                                <td class="py-2 pr-3 text-xs">
                                    {{ $tx->vehicle?->vehicle_type === 'car' ? 'Mobil' : 'Motor' }}
                                </td>
                                <td class="py-2 pr-3 text-xs">
                                    {{ $tx->slot->slot_code ?? '-' }}
                                </td>
                                <td class="py-2 pr-3 text-xs">
                                    {{ $tx->check_in?->format('d/m/Y H:i') }}
                                </td>
                                <td class="py-2 pr-3 text-xs">
                                    {{ $tx->check_out?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                                <td class="py-2 pr-3 text-xs">
                                    {{ $tx->total_minutes ?? '-' }}
                                </td>
                                <td class="py-2 pr-3 text-xs">
                                    @if(!is_null($tx->total_price))
                                        Rp {{ number_format($tx->total_price, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-2 pr-3 text-xs">
                                    <span class="inline-flex px-2 py-1 rounded-full text-[11px] border
                                        @class([
                                            'bg-emerald-500/10 text-emerald-300 border-emerald-500/40' => $tx->status === 'completed',
                                            'bg-amber-500/10 text-amber-300 border-amber-500/40' => $tx->status === 'active',
                                            'bg-rose-500/10 text-rose-300 border-rose-500/40' => $tx->status === 'cancelled',
                                        ])">
                                        {{ ucfirst($tx->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-6 text-center text-xs text-slate-500">
                                    Belum ada transaksi parkir.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const transactionsPerDay = @json($transactionsPerDay);
    const statusStats = @json($statusStats);
    const revenuePerDay = @json($revenuePerDay);

    // Grafik transaksi per hari
    new Chart(document.getElementById('transactionChart'), {
        type: 'line',
        data: {
            labels: transactionsPerDay.map(i => i.date),
            datasets: [{
                label: 'Transaksi',
                data: transactionsPerDay.map(i => i.total),
                borderWidth: 2,
                borderColor: '#10b981',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });

    // Grafik status
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(statusStats),
            datasets: [{
                data: Object.values(statusStats),
                backgroundColor: [
                    '#22c55e',
                    '#facc15',
                    '#f87171'
                ]
            }]
        },
        options: {
            cutout: '70%',        // bikin lubang tengah lebih besar
            radius: '100%',        // perkecil size lingkaran
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 10,
                        font: {
                            size: 11
                        }
                    }
                }
            },
            maintainAspectRatio: false
        }
    });


    // Grafik pendapatan
    new Chart(document.getElementById('revenueChart'), {
        type: 'bar',
        data: {
            labels: revenuePerDay.map(i => i.date),
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: revenuePerDay.map(i => i.total),
                backgroundColor: '#0ea5e9'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>
