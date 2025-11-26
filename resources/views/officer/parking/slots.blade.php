<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-white">
                    Status Slot Parkir
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Visualisasi real-time ketersediaan slot di {{ $parking->name }}.
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('officer.parking.checkin') }}"
                   class="px-3 py-2 rounded-lg bg-emerald-500/20 border border-emerald-500/40 text-emerald-200 text-xs hover:bg-emerald-500/30">
                    + Parkir Masuk
                </a>
                <a href="{{ route('officer.parking.active') }}"
                   class="px-3 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 text-xs hover:bg-slate-700">
                    Parkir Aktif
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-100">{{ $parking->name }}</p>
                <p class="text-[11px] text-slate-400">
                    Lokasi: {{ $parking->location }}
                </p>
            </div>
            <div class="flex gap-3 text-[11px]">
                <div class="flex items-center gap-1">
                    <span class="inline-block w-3 h-3 rounded-full bg-emerald-500/80"></span>
                    <span class="text-slate-300">Tersedia</span>
                </div>
                <div class="flex items-center gap-1">
                    <span class="inline-block w-3 h-3 rounded-full bg-amber-400/80"></span>
                    <span class="text-slate-300">Reserved</span>
                </div>
                <div class="flex items-center gap-1">
                    <span class="inline-block w-3 h-3 rounded-full bg-rose-500/80"></span>
                    <span class="text-slate-300">Terisi</span>
                </div>
            </div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">
            <div class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-3">
                @foreach ($slots as $slot)
                    @php
                        $baseClass = 'border rounded-xl p-3 text-center text-xs font-semibold tracking-wide';
                        $status = $slot->status;

                        $statusClass = match ($status) {
                            'available' => 'bg-emerald-500/10 border-emerald-500/40 text-emerald-100',
                            'reserved'  => 'bg-amber-500/10 border-amber-500/40 text-amber-100',
                            'occupied'  => 'bg-rose-500/10 border-rose-500/40 text-rose-100',
                            default     => 'bg-slate-800 border-slate-700 text-slate-200',
                        };
                    @endphp

                    <div class="{{ $baseClass }} {{ $statusClass }}">
                        <div class="text-sm mb-1">
                            {{ $slot->slot_code }}
                        </div>
                        <div class="text-[10px] uppercase tracking-wide">
                            {{ $status }}
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($slots->isEmpty())
                <p class="text-center text-xs text-slate-500 mt-4">
                    Belum ada slot parkir yang terdaftar.
                </p>
            @endif
        </div>
    </div>
</x-app-layout>
