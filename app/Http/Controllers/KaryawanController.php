<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\AgendaAbsen;
use App\Models\FotoAbsen;


class KaryawanController extends Controller
{
    public function index()
    {
        Carbon::setLocale('id');
        $hariIni = Carbon::now()->translatedFormat('l, d F Y');
        $tanggalSekarang = Carbon::now()->format('Y-m-d');
        
        // Menarik semua riwayat absensi
        $riwayat = AgendaAbsen::where('kary_nik', Auth::user()->nik)
                    ->orderBy('agd_abs_date', 'desc')
                    ->get();

        // Mengecek apakah hari ini karyawan sudah absen masuk atau belum
        $absenHariIni = AgendaAbsen::where('kary_nik', Auth::user()->nik)
                    ->where('agd_abs_date', $tanggalSekarang)
                    ->first();

        return view('karyawan.dashboard', compact('hariIni', 'riwayat', 'absenHariIni'));
    }

    // 1. FUNGSI MENGHITUNG JARAK (RUMUS HAVERSINE)
    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371000; // Jari-jari bumi dalam satuan meter
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * asin(sqrt($a));
        
        return $earthRadius * $c; // Mengembalikan nilai jarak dalam satuan meter
    }

    // 2. FUNGSI STORE ABSEN MASUK
    public function storeAbsen(Request $request)
    {
        // --- 1. VALIDASI FOTO WAJAH ---
        if (!$request->foto) {
            return back()->with('error', 'Gagal absen! Anda wajib mengambil foto wajah (selfie) terlebih dahulu.');
        }

        // --- 2. VALIDASI LOKASI GPS ---
        if (!$request->latitude || !$request->longitude) {
            return back()->with('error', 'Lokasi tidak ditemukan! Pastikan GPS aktif dan Anda memberikan izin lokasi.');
        }

        // --- 3. PENGATURAN & VALIDASI RADIUS RSI ---
        $rsiLat      = -7.6323998213135065;
        $rsiLon      = 111.51210283171845;
        $batasRadius = 9000000000000000; // Ubah ke 50 atau 100 (meter) setelah selesai testing

        $jarak = $this->hitungJarak($rsiLat, $rsiLon, $request->latitude, $request->longitude);

        if ($jarak > $batasRadius) {
            return back()->with('error', 'Gagal absen! Anda berada di luar area (Jarak: ' . round($jarak) . ' meter dari RS).');
        }

        // --- 4. CEK WAKTU SHIFT & SOFT WARNING ---
        $waktuSekarang = Carbon::now('Asia/Jakarta');
        $shift         = Auth::user()->shift;

        $jadwalShift = [
            'Pagi'  => '07:00',
            'Siang' => '14:00',
            'Malam' => '21:00',
        ];

        $jamBatasStr   = $jadwalShift[$shift] ?? '07:00';
        $batasJamMasuk = Carbon::createFromFormat('H:i', $jamBatasStr, 'Asia/Jakarta');

        if ($waktuSekarang->gt($batasJamMasuk)) {
            $menitTerlambat = (int) ceil($batasJamMasuk->diffInMinutes($waktuSekarang));
            $status         = 'Terlambat';
            $tipeNotif      = 'warning';
            $pesanNotif     = "Absensi tercatat, namun status Anda Terlambat {$menitTerlambat} menit dari jadwal pukul {$jamBatasStr} WIB.";
        } else {
            $status     = 'Hadir';
            $tipeNotif  = 'success';
            $pesanNotif = 'Absensi masuk berhasil dicatat tepat waktu (Hadir).';
        }

        // --- 5. DECODE & SIMPAN FILE FOTO KE STORAGE PRIVATE ---
        $image_parts    = explode(";base64,", $request->foto);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type     = $image_type_aux[1] ?? 'jpeg';
        $mime_type      = 'image/' . $image_type;
        $image_base64   = base64_decode($image_parts[1]);

        $namaFoto = 'absen_' . Auth::user()->nik . '_' . time() . '.' . $image_type;
        $pathFile = 'absen/' . $namaFoto;
        Storage::disk('local')->put($pathFile, $image_base64);

        // --- 6. SIMPAN DATA PRESENSI KE TABEL agenda_absen ---
        $agendaAbsen = AgendaAbsen::create([
            'kary_nik'     => Auth::user()->nik,
            'agd_abs_date' => $waktuSekarang->format('Y-m-d'),
            'agd_abs_hour' => $waktuSekarang->format('H:i:s'),
            'divisi'       => Auth::user()->divisi,
            'shift'        => $shift,
            'keterangan'   => $request->keterangan,
            'status'       => $status,
            'latitude'     => $request->latitude,
            'longitude'    => $request->longitude,
        ]);

        // --- 7. SIMPAN METADATA FOTO KE TABEL foto_absen ---
        FotoAbsen::create([
            'agd_abs_id'  => $agendaAbsen->agd_abs_id,
            'nama_file'   => $namaFoto,
            'path_file'   => $pathFile,
            'mime_type'   => $mime_type,
            'jenis_absen' => 'Masuk',
        ]);

        return redirect()->back()->with($tipeNotif, $pesanNotif);
    }

    // 3. FUNGSI ABSEN PULANG
    public function absenPulang(Request $request)
    {
        $tanggalSekarang = Carbon::now()->format('Y-m-d');
        
        // Menggunakan agd_abs_date (bukan tanggal)
        $absen = AgendaAbsen::where('kary_nik', Auth::user()->nik)
                    ->where('agd_abs_date', $tanggalSekarang)
                    ->first();

        if ($absen && empty($absen->jam_pulang)) {
            $absen->update([
                'jam_pulang' => Carbon::now()->format('H:i:s'),
            ]);
            
            return back()->with('success', 'Absen Pulang berhasil dicatat, Hati-hati di jalan!');
        }

        return back()->withErrors(['error' => 'Gagal mencatat absen pulang.']);
    }

    // 4. FUNGSI RESET ABSEN (KHUSUS TESTING)
    public function resetAbsen()
    {
        $tanggalSekarang = Carbon::now()->format('Y-m-d');
        
        // Menggunakan agd_abs_date (bukan tanggal)
        AgendaAbsen::where('kary_nik', Auth::user()->nik)
                   ->where('agd_abs_date', $tanggalSekarang)
                   ->delete();

        return back()->with('success', 'Data absen hari ini berhasil direset. Silakan tes absen masuk lagi!');
    }
}