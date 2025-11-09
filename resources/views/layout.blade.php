<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Aplikasi Mahasiswa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-pink-50 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-pink-500 text-white py-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center px-6">
            <h1 class="text-lg font-bold">🎓 Aplikasi Mahasiswa</h1>
            <div class="space-x-4">
                <a href="{{ route('mahasiswa.index') }}" class="hover:underline">Mahasiswa</a>
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="hover:underline">Logout</a>
            </div>
        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </nav>

    <!-- Konten Halaman -->
    <main class="flex-grow container mx-auto p-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-pink-500 text-white text-center py-4">
        <p>© {{ date('Y') }} Aplikasi Mahasiswa - Dibuat dengan ❤️</p>
    </footer>

</body>
</html>
