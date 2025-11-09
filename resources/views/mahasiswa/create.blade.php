@extends('app')

@section('title', 'Tambah Mahasiswa')

@section('content')
<div class="max-w-lg mx-auto bg-white rounded-2xl shadow-lg p-6 border border-blue-100">
    <h2 class="text-2xl font-bold mb-4 text-blue-600">Tambah Mahasiswa</h2>

    <form action="{{ route('mahasiswa.store') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-gray-700">Nama</label>
            <input type="text" name="nama" class="w-full border rounded-lg px-3 py-2" required>
        </div>
        <div>
            <label class="block text-gray-700">NIM</label>
            <input type="text" name="nim" class="w-full border rounded-lg px-3 py-2" required>
        </div>
        <div>
            <label class="block text-gray-700">Jurusan</label>
            <input type="text" name="jurusan" class="w-full border rounded-lg px-3 py-2" required>
        </div>
        <div>
            <label class="block text-gray-700">Alamat</label>
            <input type="text" name="alamat" class="w-full border rounded-lg px-3 py-2" required>
        </div>
        <div>
            <label class="block text-gray-700">No HP</label>
            <input type="text" name="no_hp" class="w-full border rounded-lg px-3 py-2" required>
        </div>

        <div class="flex justify-between items-center">
            <a href="{{ route('mahasiswa.index') }}" class="text-gray-500 hover:underline">← Kembali</a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">Simpan</button>
        </div>
    </form>
</div>
@endsection
