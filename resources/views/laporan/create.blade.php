<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan Keamanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen items-center justify-center">

<div class="bg-white p-8 rounded shadow-md w-full max-w-md mt-10 mb-10">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Buat Laporan Baru</h2>

    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-sm">
            <ul>
                @foreach($errors->all() as $err)
                    <li>- {{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('laporan.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Judul Laporan</label>
            <input class="border rounded w-full py-2 px-3 focus:outline-none focus:border-blue-500" type="text" name="judul" value="{{ old('judul') }}" placeholder="Contoh: Pintu Pagar Rusak" required>
        </div>
        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi Detail</label>
            <textarea class="border rounded w-full py-2 px-3 h-32 focus:outline-none focus:border-blue-500" name="deskripsi" placeholder="Jelaskan secara detail kejadiannya..." required>{{ old('deskripsi') }}</textarea>
        </div>
        
        <div class="flex gap-2">
            <a href="{{ route('laporan.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-bold py-2 px-4 rounded text-center w-full">Batal</a>
            <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded w-full" type="submit">Kirim Laporan</button>
        </div>
    </form>
</div>

</body>
</html>
