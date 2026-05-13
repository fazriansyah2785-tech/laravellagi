<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Mahasiswa</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-gradient-to-r from-orange-400 to-pink-500 p-6 rounded-lg shadow-xl">
                <h3 class="text-2xl font-bold text-white mb-6">Form Edit Data</h3>
                <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" class="bg-white p-6 rounded-lg">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label class="block text-gray-700">NIM</label>
                        <input type="text" name="nim" class="w-full border rounded px-3 py-2" value="{{ $mahasiswa->nim }}">
                        @error('nim') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Nama</label>
                        <input type="text" name="nama" class="w-full border rounded px-3 py-2" value="{{ $mahasiswa->nama }}">
                        @error('nama') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Jurusan</label>
                        <input type="text" name="jurusan" class="w-full border rounded px-3 py-2" value="{{ $mahasiswa->jurusan }}">
                        @error('jurusan') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="block text-gray-700">Email</label>
                        <input type="email" name="email" class="w-full border rounded px-3 py-2" value="{{ $mahasiswa->email }}">
                        @error('email') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="bg-orange-600 text-white px-4 py-2 rounded hover:bg-orange-700">Update</button>
                        <a href="{{ route('mahasiswa.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>