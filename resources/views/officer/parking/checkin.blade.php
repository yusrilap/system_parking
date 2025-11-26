<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-white">
                    Parkir Masuk
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Catat kendaraan yang baru masuk ke {{ $parking->name }}.
                </p>
            </div>
            <a href="{{ route('officer.parking.active') }}"
               class="text-xs text-emerald-300 hover:text-emerald-200">
                Lihat parkir aktif →
            </a>
        </div>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-slate-900 border border-slate-800 rounded-xl p-5">

            @if ($errors->any())
                <div class="mb-4 text-xs text-rose-300 bg-rose-500/10 border border-rose-500/40 rounded-lg p-3">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('officer.parking.checkin.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs text-slate-400 mb-1">Area parkir</label>
                    <p class="text-sm text-slate-100">
                        {{ $parking->name }}
                    </p>
                    <p class="text-[11px] text-slate-500">
                        Lokasi: {{ $parking->location }}
                    </p>
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1">Nomor Polisi</label>
                    <input type="text" name="plate_number"
                           value="{{ old('plate_number') }}"
                           placeholder="Misal: B 1234 ABC"
                           class="w-full rounded-lg border-slate-700 bg-slate-950/70 text-sm text-slate-100 focus:border-emerald-500 focus:ring focus:ring-emerald-500/20">
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1">Jenis Kendaraan</label>
                    <select name="vehicle_type"
                        class="w-full rounded-lg border-slate-700 bg-slate-950/70 text-sm text-slate-100 focus:border-emerald-500 focus:ring focus:ring-emerald-500/20">
                        <option value="car" @selected(old('vehicle_type') === 'car')>Mobil</option>
                        <option value="motorcycle" @selected(old('vehicle_type') === 'motorcycle')>Motor</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-slate-400 mb-1">Pilih Slot Parkir</label>
                    <select name="slot_id"
                        class="w-full rounded-lg border-slate-700 bg-slate-950/70 text-sm text-slate-100 focus:border-emerald-500 focus:ring focus:ring-emerald-500/20">
                        <option value="">-- Pilih slot tersedia --</option>
                        @foreach ($availableSlots as $slot)
                            <option value="{{ $slot->id }}" @selected(old('slot_id') == $slot->id)>
                                {{ $slot->slot_code }} ({{ $slot->status }})
                            </option>
                        @endforeach
                    </select>
                    @if ($availableSlots->isEmpty())
                        <p class="text-[11px] text-rose-300 mt-1">
                            Tidak ada slot kosong. Parkiran penuh.
                        </p>
                    @endif
                </div>

                <div class="pt-2 flex items-center justify-between">
                    <button type="submit"
                        class="px-4 py-2 rounded-lg bg-emerald-500/20 text-emerald-200 border border-emerald-500/40 text-sm hover:bg-emerald-500/30 disabled:opacity-50"
                        @disabled($availableSlots->isEmpty())>
                        Simpan Parkir Masuk
                    </button>

                    <a href="{{ route('officer.dashboard') }}"
                       class="text-xs text-slate-400 hover:text-slate-200">
                        ← Kembali ke dashboard
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
