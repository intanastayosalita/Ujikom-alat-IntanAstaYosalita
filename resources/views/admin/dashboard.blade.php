<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                <div class="bg-blue-50 rounded-xl p-5 shadow-sm">
                    <p class="text-xs font-medium text-blue-600 uppercase tracking-wide">Total Dipinjam</p>
                    <p class="text-4xl font-semibold text-blue-900 mt-2">{{ $stats['total_dipinjam'] }}</p>
                    <p class="text-xs text-blue-400 mt-1">semua peminjaman</p>
                </div>

                <div class="bg-yellow-50 rounded-xl p-5 shadow-sm">
                    <p class="text-xs font-medium text-yellow-600 uppercase tracking-wide">Menunggu Verifikasi</p>
                    <p class="text-4xl font-semibold text-yellow-900 mt-2">{{ $stats['menunggu'] }}</p>
                    <p class="text-xs text-yellow-400 mt-1">belum diproses</p>
                </div>

                <div class="bg-orange-50 rounded-xl p-5 shadow-sm">
                    <p class="text-xs font-medium text-orange-600 uppercase tracking-wide">Proses Dipinjam</p>
                    <p class="text-4xl font-semibold text-orange-900 mt-2">{{ $stats['dipinjam'] }}</p>
                    <p class="text-xs text-orange-400 mt-1">sedang dipinjam</p>
                </div>

                <div class="bg-green-50 rounded-xl p-5 shadow-sm">
                    <p class="text-xs font-medium text-green-600 uppercase tracking-wide">Peminjaman Selesai</p>
                    <p class="text-4xl font-semibold text-green-900 mt-2">{{ $stats['selesai'] }}</p>
                    <p class="text-xs text-green-400 mt-1">sudah dikembalikan</p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>