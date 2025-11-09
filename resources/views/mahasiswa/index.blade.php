@extends('app')

@section('title', 'Data Mahasiswa')

@section('content')
<div class="max-w-5xl mx-auto bg-white rounded-2xl shadow-lg p-6 border border-pink-100">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold text-gray-700">📋 Daftar Mahasiswa</h2>
        <a href="{{ route('mahasiswa.create') }}" class="bg-pink-500 hover:bg-pink-600 text-white px-4 py-2 rounded-lg">+ Tambah</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <table class="min-w-full border border-gray-300 text-sm">
        <thead class="bg-pink-100 text-gray-700">
            <tr>
                <th class="px-3 py-2 border">No</th>
                <th class="px-3 py-2 border">Nama</th>
                <th class="px-3 py-2 border">NIM</th>
                <th class="px-3 py-2 border">Jurusan</th>
                <th class="px-3 py-2 border">Alamat</th>
                <th class="px-3 py-2 border">No HP</th>
                <th class="px-3 py-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mahasiswas as $mhs)
            <tr class="hover:bg-gray-50">
                <td class="border px-3 py-2">{{ $loop->iteration }}</td>
                <td class="border px-3 py-2">{{ $mhs->nama }}</td>
                <td class="border px-3 py-2">{{ $mhs->nim }}</td>
                <td class="border px-3 py-2">{{ $mhs->jurusan }}</td>
                <td class="border px-3 py-2">{{ $mhs->profil->alamat ?? '-' }}</td>
                <td class="border px-3 py-2">{{ $mhs->profil->no_hp ?? '-' }}</td>
                <td class="border px-3 py-2 text-center">
                    <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded">Edit</a>
                    <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded" onclick="return confirm('Hapus data ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-4 text-gray-500">Belum ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $mahasiswas->links() }}
    </div>
</div>
@endsection
