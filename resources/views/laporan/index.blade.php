<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keamanan Anda</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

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

<div class="container mx-auto mt-8 p-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Laporan Keamanan Anda</h1>
        <div class="flex gap-2">
            <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow">Kembali</a>
            <a href="{{ route('laporan.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">+ Buat Laporan</a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-100 text-gray-700 uppercase text-sm border-b">
                    <th class="p-4">Tanggal</th>
                    <th class="p-4">Judul</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporans as $lap)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-4 text-sm text-gray-500">{{ $lap->created_at->format('d M Y, H:i') }}</td>
                    <td class="p-4 font-semibold text-gray-800">{{ $lap->judul }}</td>
                    <td class="p-4">
                        @if($lap->status === 'Selesai')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">{{ $lap->status }}</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold">{{ $lap->status }}</span>
                        @endif
                    </td>
                    <td class="p-4 flex gap-2">
                        <a href="{{ route('laporan.edit', $lap) }}" class="text-blue-600 hover:underline text-sm font-semibold">Edit</a>
                        <form action="{{ route('laporan.destroy', $lap) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-sm font-semibold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="p-4 text-center text-gray-500">Anda belum membuat laporan apapun.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
