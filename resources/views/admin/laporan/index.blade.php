<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Laporan Masuk</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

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

<div class="container mx-auto mt-8 p-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Laporan Masuk</h1>
        <a href="{{ route('admin.dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded shadow">Kembali</a>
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
                    <th class="p-4">Pelapor</th>
                    <th class="p-4">Judul & Deskripsi</th>
                    <th class="p-4 text-center">Status</th>
                    <th class="p-4 text-center">Aksi Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporans as $lap)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-4 text-sm text-gray-500 whitespace-nowrap">{{ $lap->created_at->format('d M Y, H:i') }}</td>
                    <td class="p-4 font-semibold text-gray-800">{{ $lap->user->name }}</td>
                    <td class="p-4">
                        <div class="font-bold">{{ $lap->judul }}</div>
                        <div class="text-sm text-gray-600 mt-1">{{ $lap->deskripsi }}</div>
                    </td>
                    <td class="p-4 text-center">
                        @if($lap->status === 'Selesai')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">{{ $lap->status }}</span>
                        @else
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-bold">{{ $lap->status }}</span>
                        @endif
                    </td>
                    <td class="p-4 text-center">
                        <form action="{{ route('admin.laporan.update_status', $lap) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="status" class="border p-1 rounded text-sm focus:outline-none focus:border-purple-500" onchange="this.form.submit()">
                                <option value="Belum Diproses" {{ $lap->status == 'Belum Diproses' ? 'selected' : '' }}>Belum Diproses</option>
                                <option value="Selesai" {{ $lap->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">Belum ada laporan masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
