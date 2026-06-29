<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 h-screen flex flex-col">

<nav class="bg-blue-600 p-4 text-white flex justify-between items-center shadow-md">
    <div class="font-bold text-xl">User Dashboard</div>
    <div class="flex items-center gap-4">
        <span>Halo, {{ Auth::user()->name }}</span>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-sm font-semibold transition">Logout</button>
        </form>
    </div>
</nav>

<div class="container mx-auto mt-10 p-5">
    <div class="bg-white p-8 rounded shadow-sm border text-center">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Selamat Datang di Halaman User!</h1>
        <p class="text-gray-600 mb-6">Ini adalah halaman dashboard yang bisa diakses oleh semua pengguna yang telah login.</p>

        <a href="{{ route('laporan.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition mb-8 shadow-md">
            Kelola Laporan Keamanan Saya
        </a>

        @can('is-admin')
            <div class="mt-8 p-4 bg-yellow-50 border border-yellow-200 rounded-md">
                <p class="text-yellow-800 mb-3 font-semibold">Anda login sebagai Admin. Anda memiliki akses ke Dashboard Admin.</p>
                <a href="{{ route('admin.dashboard') }}" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded transition">
                    Ke Dashboard Admin &rarr;
                </a>
            </div>
        @endcan
    </div>
</div>

</body>
</html>
