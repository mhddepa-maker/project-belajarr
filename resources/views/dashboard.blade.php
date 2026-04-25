<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Transaksi</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <div class="flex">
        <div class="w-64 bg-slate-800 min-h-screen fixed p-5 text-white">
            <h2 class="text-2xl font-bold mb-10">User Panel</h2>
            <nav>
                <a href="#" class="block py-2.5 px-4 rounded bg-blue-600 mb-2">Dashboard</a>
                <a href="#" class="block py-2.5 px-4 rounded hover:bg-slate-700">Profil</a>
            </nav>
        </div>

        <div class="flex-1 p-10 ml-64 bg-gray-50 min-h-screen">
            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Ringkasan Aktivitas</h1>
                <p class="text-gray-500">Sabtu, 25 April 2026</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
                    <p class="text-sm text-gray-500 uppercase font-semibold">Status Akun</p>
                    <h2 class="text-2xl font-bold text-gray-800">Aktif</h2>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
                    <p class="text-sm text-gray-500 uppercase font-semibold">Level User</p>
                    <h2 class="text-2xl font-bold text-gray-800">Administrator</h2>
                </div>
            </div>

            <div class="bg-white p-8 rounded-xl shadow-sm mb-8">
                <h2 class="text-xl font-bold mb-6 text-gray-700">Input Transaksi Baru</h2>
                <form action="/simpan-transaksi" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    @csrf
                    <input type="text" name="nama_barang" placeholder="Nama Barang" class="border p-3 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" required>
                    <input type="number" name="jumlah" placeholder="Jumlah" class="border p-3 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" required>
                    <select name="status" class="border p-3 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="Sukses">Sukses</option>
                        <option value="Pending">Pending</option>
                    </select>
                    <button type="submit" class="bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition">Simpan Data</button>
                </form>
            </div>

            <div class="bg-white p-8 rounded-xl shadow-sm">
                <h2 class="text-xl font-bold mb-6 text-gray-700">Riwayat Transaksi Terakhir</h2>
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-gray-400 border-b">
                            <th class="pb-4 font-semibold">Nama Barang</th>
                            <th class="pb-4 font-semibold text-center">Jumlah</th>
                            <th class="pb-4 font-semibold text-center">Status</th>
                            <th class="pb-4 font-semibold text-right">Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($semua_transaksi as $t)
                        <tr class="border-b last:border-0 hover:bg-gray-50 transition">
                            <td class="py-4 font-medium text-gray-800">{{ $t->nama_barang }}</td>
                            <td class="py-4 text-center text-gray-600">{{ $t->jumlah }}</td>
                            <td class="py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $t->status == 'Sukses' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' }}">
                                    {{ $t->status }}
                                </span>
                            </td>
                            <td class="py-4 text-right text-sm text-gray-400">{{ $t->created_at }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>