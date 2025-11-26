<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-white">
                    Officer Dashboard
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Kelola kendaraan yang masuk dan keluar area parkir.
                </p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('officer.parking.checkin') }}"
                   class="px-3 py-2 rounded-lg bg-emerald-500/20 border border-emerald-500/40 text-emerald-200 text-xs hover:bg-emerald-500/30">
                    + Parkir Masuk
                </a>
                <a href="{{ route('officer.parking.active') }}"
                   class="px-3 py-2 rounded-lg bg-slate-800 border border-slate-700 text-slate-200 text-xs hover:bg-slate-700">
                    Lihat Parkir Aktif
                </a>

                <a href="{{ route('officer.parking.slots') }}"
                    class="px-3 py-2 rounded-lg bg-sky-500/20 border border-sky-500/40 text-sky-200 text-xs hover:bg-sky-500/30">
                    Status Slot
                </a>
            </div>
        </div>
    </x-slot>

    <div class="p-6 text-slate-300">
        <p class="text-sm text-slate-400">
            Gunakan tombol di kanan atas untuk mengelola parkir.
        </p>
    </div>
</x-app-layout>
