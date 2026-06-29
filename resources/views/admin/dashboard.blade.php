<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 h-screen flex flex-col">

<nav class="bg-purple-700 p-4 text-white flex justify-between items-center shadow-md">
    <div class="font-bold text-xl">Admin Dashboard</div>
    <div class="flex items-center gap-4">
        <span>Halo Admin, {{ Auth::user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-sm font-semibold transition">Logout</button>
        </form>
    </div>
</nav>

<div class="container mx-auto mt-10 p-5">
    <div class="bg-white p-8 rounded shadow-sm border text-center">
        <div class="inline-block bg-purple-100 text-purple-800 px-4 py-2 rounded-full font-bold mb-4">
            Terproteksi Gate 'is-admin'
        </div>
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Selamat Datang di Halaman Admin!</h1>
        <p class="text-gray-600 mb-6">Halaman ini hanya bisa diakses oleh akun dengan Role <strong>'admin'</strong>.</p>
        
        <div class="flex flex-col gap-4 items-center mb-8">
            <a href="{{ route('admin.users.index') }}" class="inline-block bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-md w-64">
                Manajemen Pengguna
            </a>
            
            <a href="{{ route('admin.laporan.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-md w-64">
                Lihat Semua Laporan
            </a>
        </div>

        <a href="{{ route('dashboard') }}" class="text-blue-500 hover:underline">
            &larr; Kembali ke Dashboard Utama
        </a>
    </div>
</div>

</body>
</html>
