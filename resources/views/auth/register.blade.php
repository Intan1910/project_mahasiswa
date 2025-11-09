@extends('layout')

@section('title', 'Register Admin')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-lg mt-10">
    <h2 class="text-2xl font-bold text-center mb-6 text-pink-600">Register Admin</h2>

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}"
                class="w-full border-gray-300 rounded-lg p-3 focus:ring-pink-500 focus:border-pink-500">
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}"
                class="w-full border-gray-300 rounded-lg p-3 focus:ring-pink-500 focus:border-pink-500">
            <input type="password" name="password" placeholder="Password"
                class="w-full border-gray-300 rounded-lg p-3 focus:ring-pink-500 focus:border-pink-500">
            <input type="password" name="password_confirmation" placeholder="Konfirmasi Password"
                class="w-full border-gray-300 rounded-lg p-3 focus:ring-pink-500 focus:border-pink-500">

            <button type="submit"
                class="w-full bg-pink-500 hover:bg-pink-600 text-white py-2 rounded-lg font-semibold transition">
                Register
            </button>
        </div>
    </form>

    <p class="text-center text-gray-600 mt-4">
        Sudah punya akun? <a href="{{ route('login') }}" class="text-pink-500 hover:underline">Login di sini</a>
    </p>
</div>
@endsection
