<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Pegawai - RSI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen p-4 md:p-8">

    <div class="max-w-4xl mx-auto space-y-6">
        
        <!-- Banner Header -->
        <div class="bg-green-600 rounded-lg p-5 flex justify-between items-center text-white shadow-md">
            <div>
                <h1 class="text-2xl font-bold">Portal Pegawai</h1>
                <p class="text-sm opacity-90">{{ Auth::user()->name }} | NIK: {{ Auth::user()->nik }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded shadow transition">
                    Logout
                </button>
            </form>
        </div>

        <!-- Alert Success -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                <i class="fa-solid fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('warning'))
            <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4">
                <i class="fa-solid fa-clock mr-2"></i> {{ session('warning') }}
            </div>
        @endif

        <!-- Alert Error (JIKA DI LUAR RADIUS / GAGAL) -->
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                <i class="fa-solid fa-triangle-exclamation mr-2"></i> {{ session('error') }}
            </div>
        @endif

        <!-- Card Presensi Hari Ini -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 text-center">
            <h2 class="text-xl font-bold text-gray-800">Presensi Hari Ini</h2>
            <p class="text-gray-600 mt-1 font-medium">{{ $hariIni }}</p>

            <div class="mt-6 flex justify-center gap-4">
                
                @if(!$absenHariIni)
                    <!-- JIKA BELUM ABSEN MASUK HARI INI -->
                    <button onclick="bukaModal()" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-6 rounded-md shadow-sm flex items-center transition">
                        <i class="fa-solid fa-clock mr-2"></i> Absen Masuk
                    </button>
                    <button disabled class="bg-gray-300 text-gray-500 font-semibold py-2.5 px-6 rounded-md shadow-sm flex items-center cursor-not-allowed">
                        <i class="fa-solid fa-house mr-2"></i> Absen Pulang
                    </button>

                @elseif($absenHariIni && empty($absenHariIni->jam_pulang))
                    <!-- JIKA SUDAH ABSEN MASUK, TAPI BELUM ABSEN PULANG -->
                    <button disabled class="bg-gray-300 text-gray-500 font-semibold py-2.5 px-6 rounded-md shadow-sm flex items-center cursor-not-allowed">
                        <i class="fa-solid fa-check mr-2"></i> Sudah Masuk
                    </button>
                    
                    <form action="/karyawan/absen-pulang" method="POST" class="inline-block">
                        @csrf
                        <button type="submit" onclick="return confirm('Yakin ingin absen pulang sekarang?')" class="bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2.5 px-6 rounded-md shadow-sm flex items-center transition">
                            <i class="fa-solid fa-house mr-2"></i> Absen Pulang
                        </button>
                    </form>

                @else
                    <!-- JIKA SUDAH SELESAI ABSEN MASUK & PULANG HARI INI -->
                    <div class="bg-green-100 text-green-700 font-semibold py-2.5 px-6 rounded-md border border-green-300 flex items-center">
                        <i class="fa-solid fa-circle-check mr-2"></i> Kehadiran Hari Ini Selesai
                    </div>
                @endif

            </div>
        </div>

        <!-- Tombol Reset (Khusus Testing) -->
        <div class="mt-4 flex justify-start">
            <!-- UBAH BAGIAN ACTION DI BAWAH INI -->
            <form action="{{ route('absen.reset') }}" method="POST">
                @csrf
                <button type="submit" onclick="return confirm('Hapus semua riwayat absenmu hari ini?')" class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-semibold py-1 px-3 rounded shadow-sm">
                    <i class="fa-solid fa-trash mr-1"></i> Reset Absen Hari Ini (Testing)
                </button>
            </form>
        </div>

        <!-- Card Riwayat Absensi -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-4 border-b border-gray-200">
                <h3 class="text-lg font-bold text-gray-800">Riwayat Absensi Terakhir</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 text-gray-700 text-sm">
                            <th class="p-3 font-semibold border-b">Tanggal</th>
                            <th class="p-3 font-semibold border-b">Shift</th>
                            <th class="p-3 font-semibold border-b">Masuk</th>
                            <th class="p-3 font-semibold border-b">Pulang</th>
                            <th class="p-3 font-semibold border-b text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Looping data dari database -->
                        @forelse($riwayat as $absen)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="p-3 text-sm text-gray-700">
                                <!-- Mengecek apakah tanggal ada sebelum diformat -->
                                {{ $absen->agd_abs_date ? \Carbon\Carbon::parse($absen->agd_abs_date)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="p-3 text-sm text-gray-700">{{ $absen->shift ?? '-' }}</td>
                            <td class="p-3 text-sm font-semibold text-blue-600">{{ $absen->agd_abs_hour ?? '-' }}</td>
                            <td class="p-3 text-sm text-gray-700">{{ $absen->jam_pulang ?? '-' }}</td>
                                <td class="p-3 text-sm text-center">
                                    @if($absen->status == 'Terlambat')
                                        <!-- Jika Terlambat, warna jadi Merah -->
                                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold border border-red-200">
                                            {{ $absen->status }}
                                        </span>
                                    @else
                                        <!-- Jika Hadir, warna tetap Hijau -->
                                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-200">
                                            {{ $absen->status }}
                                        </span>
                                    @endif
                                </td>
                        </tr>
                        @empty
                        <!-- Muncul jika database benar-benar kosong -->
                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-500 text-sm">
                                Belum ada riwayat absensi.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- MODAL FORM ABSEN MASUK -->
    <div id="modalAbsen" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-md mx-4 overflow-hidden">
            <div class="p-4 border-b border-gray-200 flex items-center">
                <i class="fa-solid fa-file-signature text-gray-500 mr-2 text-xl"></i>
                <h2 class="text-lg font-bold text-gray-800">Form Presensi Masuk</h2>
            </div>
            
            <form action="/karyawan/absen" method="POST" class="p-5 space-y-4">
                @csrf
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Karyawan</label>
                    <input type="text" value="{{ Auth::user()->name }}" readonly class="w-full bg-gray-100 border border-gray-300 text-gray-600 rounded px-3 py-2 text-sm outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">NIK</label>
                    <input type="text" value="{{ Auth::user()->nik }}" readonly class="w-full bg-gray-100 border border-gray-300 text-gray-600 rounded px-3 py-2 text-sm outline-none">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Waktu Sekarang</label>
                    <input type="text" id="jamSekarang" readonly class="w-full bg-blue-50 border border-blue-200 text-blue-700 font-bold rounded px-3 py-2 text-sm outline-none">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Divisi / Unit Kerja</label>
                        <!-- Mengambil data langsung dari profil user -->
                        <input type="text" name="divisi" value="{{ Auth::user()->divisi }}" readonly class="w-full bg-gray-100 border border-gray-300 text-gray-600 rounded px-3 py-2 text-sm outline-none cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Shift</label>
                        <!-- Mengambil data langsung dari profil user -->
                        <input type="text" name="shift" value="{{ Auth::user()->shift }}" readonly class="w-full bg-gray-100 border border-gray-300 text-gray-600 rounded px-3 py-2 text-sm outline-none cursor-not-allowed">
                    </div>
                </div>

                <!-- Input Tersembunyi untuk Data -->
                <input type="hidden" name="foto" id="fotoInput" required>
                <input type="hidden" name="latitude" id="latInput" required>
                <input type="hidden" name="longitude" id="longInput" required>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Bukti Kehadiran & Lokasi</label>
                    <!-- Tampilan Kamera -->
                    <div class="relative bg-gray-200 rounded-lg overflow-hidden h-48 w-full flex items-center justify-center border border-gray-300">
                        <video id="webcam" autoplay playsinline class="w-full h-full object-cover"></video>
                        <canvas id="canvas" class="hidden"></canvas>
                        <img id="photoPreview" class="hidden w-full h-full object-cover absolute top-0 left-0 z-10" />
                        
                        <!-- Indikator Lokasi -->
                        <div id="locationStatus" class="absolute bottom-2 right-2 bg-black bg-opacity-60 text-white text-xs px-2 py-1 rounded z-20 flex items-center">
                            <i class="fa-solid fa-spinner fa-spin mr-1"></i> Mencari Lokasi...
                        </div>
                    </div>
                    
                    <div class="flex gap-2 mt-2">
                        <button type="button" id="btnCapture" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-4 py-2 rounded font-semibold transition w-full">
                            <i class="fa-solid fa-camera mr-1"></i> Ambil Foto
                        </button>
                        <button type="button" id="btnRetake" class="hidden bg-yellow-500 hover:bg-yellow-600 text-white text-xs px-4 py-2 rounded font-semibold transition w-full">
                            <i class="fa-solid fa-rotate mr-1"></i> Ulangi
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Keterangan (Opsional)</label>
                    <textarea name="keterangan" rows="2" class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:ring-green-500 focus:border-green-500" placeholder="Contoh: Hadir tepat waktu / Izin terlambat..."></textarea>
                </div>

                <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                    <button type="button" onclick="tutupModal()" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded text-sm font-semibold transition">
                        Batal
                    </button>
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded text-sm font-semibold transition">
                        Kirim Presensi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let videoStream = null;

        function bukaModal() {
            document.getElementById('modalAbsen').classList.remove('hidden');
            updateJam();
            
            // 1. Nyalakan Kamera
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(function(stream) {
                    videoStream = stream;
                    document.getElementById('webcam').srcObject = stream;
                })
                .catch(function(err) {
                    alert("Gagal mengakses kamera: " + err);
                });

            // 2. Dapatkan Lokasi GPS
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        document.getElementById('latInput').value = position.coords.latitude;
                        document.getElementById('longInput').value = position.coords.longitude;
                        document.getElementById('locationStatus').innerHTML = '<i class="fa-solid fa-location-dot text-green-400 mr-1"></i> Lokasi Ditemukan';
                    },
                    function(error) {
                        document.getElementById('locationStatus').innerHTML = '<i class="fa-solid fa-triangle-exclamation text-red-400 mr-1"></i> Gagal ambil lokasi';
                    }
                );
            }
        }

        function tutupModal() {
            document.getElementById('modalAbsen').classList.add('hidden');
            // Matikan kamera saat ditutup agar tidak boros baterai
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
            }
        }

        // Logika Tombol Ambil Foto
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('canvas');
        const photoPreview = document.getElementById('photoPreview');
        const fotoInput = document.getElementById('fotoInput');
        const btnCapture = document.getElementById('btnCapture');
        const btnRetake = document.getElementById('btnRetake');

        btnCapture.addEventListener('click', function() {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            canvas.getContext('2d').drawImage(video, 0, 0);
            
            const photoData = canvas.toDataURL('image/jpeg');
            fotoInput.value = photoData;
            photoPreview.src = photoData;
            
            photoPreview.classList.remove('hidden');
            btnCapture.classList.add('hidden');
            btnRetake.classList.remove('hidden');
        });

        // Logika Tombol Ulangi Foto
        btnRetake.addEventListener('click', function() {
            fotoInput.value = "";
            photoPreview.classList.add('hidden');
            btnCapture.classList.remove('hidden');
            btnRetake.classList.add('hidden');
        });

        function updateJam() {
            const now = new Date();
            const jam = String(now.getHours()).padStart(2, '0');
            const menit = String(now.getMinutes()).padStart(2, '0');
            const detik = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('jamSekarang').value = `${jam}.${menit}.${detik}`;
        }
        setInterval(updateJam, 1000);
    </script>
</body>
</html>