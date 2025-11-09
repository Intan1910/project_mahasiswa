@extends('app')

@section('title', 'Edit Mahasiswa')

@section('content')
<div class="max-w-lg mx-auto bg-white rounded-2xl shadow-lg p-6 border border-green-100">
    <h2 class="text-2xl font-bold mb-4 text-green-600">Edit Mahasiswa</h2>

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-gray-700">Nama</label>
            <input type="text" name="nama" value="{{ $mahasiswa->nama }}" class="w-full border rounded-lg px-3 py-2" required>
        </div>
        <div>
            <label class="block text-gray-700">Jurusan</label>
            <input type="text" name="jurusan" value="{{ $mahasiswa->jurusan }}" class="w-full border rounded-lg px-3 py-2" required>
        </div>
        <div>
            <label class="block text-gray-700">Alamat</label>
            <input type="text" name="alamat" value="{{ $mahasiswa->profil->alamat }}" class="w-full border rounded-lg px-3 py-2" required>
        </div>
        <div>
            <label class="block text-gray-700">No HP</label>
            <input type="text" name="no_hp" value="{{ $mahasiswa->profil->no_hp }}" class="w-full border rounded-lg px-3 py-2" required>
        </div>

        <div class="flex justify-between items-center">
            <a href="{{ route('mahasiswa.index') }}" class="text-gray-500 hover:underline">← Kembali</a>
            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">Update</button>
        </div>
    </form>
</div>
@endsection
