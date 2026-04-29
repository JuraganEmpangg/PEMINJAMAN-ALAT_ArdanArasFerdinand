<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Alat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">
                    Edit Alat
                </h3>

                {{-- 🔥 TAMBAH enctype --}}
                <form action="{{ route('admin.alat.update', $alat->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- NAMA --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Nama Alat</label>
                        <input type="text" name="nama_alat" value="{{ $alat->nama_alat }}"
                            class="shadow border rounded w-full py-2 px-3 text-gray-700"
                            required>
                    </div>

                    {{-- KATEGORI --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Kategori</label>
                        <select name="kategori_id"
                                class="shadow border rounded w-full py-2 px-3 text-gray-700">
                            @foreach ($kategoris as $k)
                                <option value="{{ $k->id }}" {{ $alat->kategori_id == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- STOK --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Stok</label>
                        <input type="number" name="stok" value="{{ $alat->stok }}"
                            class="shadow border rounded w-full py-2 px-3 text-gray-700"
                            required>
                    </div>

                    {{-- 🔥 GAMBAR LAMA --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Gambar Saat Ini</label>

                        @if($alat->gambar)
                            <img src="{{ asset('storage/gambar_alat/' . $alat->gambar) }}"
                                 class="w-32 h-32 object-cover rounded shadow">
                        @else
                            <p class="text-gray-400 text-sm">Belum ada gambar</p>
                        @endif
                    </div>

                    {{-- 🔥 INPUT GAMBAR BARU --}}
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Ganti Gambar</label>
                        <input type="file" name="gambar"
                               class="w-full text-sm text-gray-700">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengganti gambar</p>
                    </div>

                    {{-- BUTTON --}}
                    <div class="flex items-center justify-between mt-6">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Simpan Perubahan
                        </button>

                        <a href="{{ route('admin.alat') }}"
                        class="text-sm text-gray-500 hover:text-gray-800">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>