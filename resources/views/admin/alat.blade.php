<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Kelola Kategori') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Tambah Kategori</h3>
                {{-- Form Tambah Data Alat --}}
        <form action="{{ route('admin.alat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">    @csrf
    
    <div>
        <input type="text" name="nama_alat" placeholder="Nama Alat" required
               class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
    </div>

    <div class="flex gap-4">
        <select name="kategori_id" 
                class="w-2/3 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            @foreach ($kategoris as $k)
                <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
            @endforeach
        </select>

        <input type="number" name="stok" placeholder="Stok" required
               class="w-1/3 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
    </div>

        {{-- Tambah input foto --}}
    <div>
        <label class="block text-sm text-gray-600 mb-1">Foto Alat</label>
        <input type="file" name="foto" accept="image/*"
               class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
    </div>

    <button type="submit" 
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 rounded-md text-sm transition">
        Simpan Alat
    </button>
</form>

            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Daftar Kategori</h3>
                <div class="overflow-x-auto">
                    {{-- Tabel Daftar Alat --}}
                    <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                            Foto
                        </th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                            Nama Alat
                        </th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                            Kategori
                        </th>
                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                            stok
                        </th>
                        <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
    @foreach ($alats as $a)
        <tr>

            <td class="px-4 py-2">
                @if ($a->foto)
                    <img src="{{ asset('storage/' . $a->foto) }}" 
                    class="w-12 h-12 object-cover rounded-md">
                @else
                    <div class="w-12 h-12 bg-gray-100 rounded-md flex items-center justify-center text-gray-400 text-xs">
                        No foto
                    </div>
                @endif
            </td>

            <td class="px-4 py-2 text-sm text-gray-800">
                {{ $a->nama_alat }}
            </td>

            <td class="px-4 py-2 text-sm text-gray-500">
                {{ $a->kategori->nama_kategori }}
            </td>

            <td class="px-4 py-2 text-sm text-center text-gray-800">
                {{ $a->stok }}
            </td>

            <td class="px-4 py-2 text-right space-x-2">

                {{-- Tombol Edit --}}
                <a href="{{ route('admin.alat.edit', $a->id) }}"
                    class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                    Edit
                </a>

                {{-- Tombol Hapus --}}
                <form action="{{ route('admin.alat.destroy', $a->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        onclick="return confirm('Hapus alat ini?')"
                        class="text-red-600 hover:text-red-900 text-sm font-medium">
                        Hapus
                    </button>
                </form>

            </td>
        </tr>
    @endforeach
</tbody>
            </table>
                </div>
            </div>

            
            
        </div>
    </div>
</x-app-layout>