@extends('layout')

@section('title', 'Login Admin')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-lg mt-10">
    <h2 class="text-2xl font-bold text-center mb-6 text-pink-600">Login Admin</h2>

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="space-y-4">
            <input type="email" name="email" placeholder="Email"
                class="w-full border-gray-300 rounded-lg p-3 focus:ring-pink-500 focus:border-pink-500">
            <input type="password" name="password" placeholder="Password"
                class="w-full border-gray-300 rounded-lg p-3 focus:ring-pink-500 focus:border-pink-500">

            <button type="submit"
                class="w-full bg-pink-500 hover:bg-pink-600 text-white py-2 rounded-lg font-semibold transition">
                Login
            </button>
        </div>
    </form>

    <p class="text-center text-gray-600 mt-4">
        Belum punya akun? <a href="{{ route('register') }}" class="text-pink-500 hover:underline">Daftar di sini</a>
    </p>
</div>
@endsection
