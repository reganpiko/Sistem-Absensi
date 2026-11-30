<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portal RSI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen p-4 md:p-8">

    <div class="max-w-6xl mx-auto space-y-6">
        
        <!-- Banner Header Admin -->
        <div class="bg-blue-800 rounded-lg p-5 flex justify-between items-center text-white shadow-md">
            <div>
                <h1 class="text-2xl font-bold"><i class="fa-solid fa-user-tie mr-2"></i>Dashboard Admin</h1>
                <p class="text-sm opacity-90">Panel Rekapitulasi Presensi Pegawai</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded shadow transition">
                    Logout
                </button>
            </form>
        </div>

        <!-- FORM FILTER PENCARIAN -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
            <form action="/admin/dashboard" method="GET" class="flex flex-col md:flex-row gap-4 items-end">
                
                <div class="w-full md:w-1/4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Cari Nama Karyawan</label>
                    <input type="text" name="nama" value="{{ request('nama') }}" placeholder="Ketik nama..." class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>

                <div class="w-full md:w-1/4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Dari Tanggal</label>
                    <input type="date" name="tanggal_awal" value="{{ request('tanggal_awal') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>

                <div class="w-full md:w-1/4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Sampai Tanggal</label>
                    <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:ring-blue-500 focus:border-blue-500 outline-none">
                </div>

                <div class="w-full md:w-1/4 flex gap-2">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded shadow-sm text-sm w-full transition">
                        <i class="fa-solid fa-filter mr-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="bg-gray-400 hover:bg-gray-500 text-white font-semibold py-2 px-4 rounded shadow-sm text-sm w-full text-center transition">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Tabel Rekap Data -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                <h3 class="text-lg font-bold text-gray-800">Semua Data Kehadiran</h3>
                
                <!-- TOMBOL CETAK EXCEL (Membawa status filter berkat request()->all()) -->
                <a href="{{ route('admin.export', request()->all()) }}" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded shadow-sm text-sm flex items-center transition">
                    <i class="fa-solid fa-file-excel mr-2"></i> Cetak Excel
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-200 text-gray-700 text-sm">
                            <th class="p-3 font-semibold border-b">Tanggal</th>
                            <th class="p-3 font-semibold border-b">NIK</th>
                            <!-- DUA KOLOM BARU DI BAWAH INI -->
                            <th class="p-3 font-semibold border-b">Nama Karyawan</th>
                            <th class="p-3 font-semibold border-b">Divisi</th>
                            
                            <th class="p-3 font-semibold border-b">Shift</th>
                            <th class="p-3 font-semibold border-b">Jam Masuk</th>
                            <th class="p-3 font-semibold border-b">Jam Pulang</th>
                            <th class="p-3 font-semibold border-b text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semuaAbsen as $absen)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td>
                                {{ $absen->agd_abs_date ? \Carbon\Carbon::parse($absen->agd_abs_date)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="p-3 text-sm font-bold text-gray-800">{{ $absen->kary_nik }}</td>
                            
                            <!-- MENAMPILKAN NAMA & DIVISI -->
                            <td class="p-3 text-sm font-medium text-gray-700">
                                {{ $absen->user->name ?? 'Tanpa Nama' }}
                            </td>
                            <td class="p-3 text-sm text-gray-700">{{ $absen->divisi ?? '-' }}</td>

                            <td class="p-3 text-sm text-gray-700">{{ $absen->shift ?? '-' }}</td>
                            <td class="p-3 text-sm font-semibold text-blue-600">{{ $absen->agd_abs_hour ?? '-' }}</td>
                            <td class="p-3 text-sm text-gray-700">{{ $absen->jam_pulang ?? '-' }}</td>
                            
                            <!-- Kolom Status -->
                            <td class="p-3 text-sm text-center">
                                @if($absen->status == 'Terlambat')
                                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold border border-red-200">
                                        {{ $absen->status }}
                                    </span>
                                @else
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-200">
                                        {{ $absen->status ?? 'Hadir' }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <!-- Ubah colspan menjadi 8 karena sekarang ada 8 kolom -->
                            <td colspan="8" class="p-6 text-center text-gray-500 text-sm">
                                Belum ada data absensi yang sesuai filter.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>
</html>