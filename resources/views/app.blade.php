<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Data Mahasiswa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-pink-100 via-white to-blue-100 min-h-screen flex flex-col">

    <nav class="bg-white shadow-md p-4 flex justify-between items-center">
        <h1 class="text-2xl font-bold text-pink-500">🎓 CRUD Mahasiswa</h1>
        <a href="{{ route('mahasiswa.index') }}" class="text-blue-600 hover:underline">Beranda</a>
    </nav>

    <main class="flex-grow container mx-auto px-4 py-6">
        @yield('content')
    </main>

    <footer class="bg-white text-center py-4 text-gray-500 text-sm shadow-inner">
        &copy; {{ date('Y') }} Mini Project Laravel  💖
    </footer>

</body>
</html>
