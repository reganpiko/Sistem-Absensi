# Dokumentasi Lokasi dan Mekanisme Penyimpanan Foto Selfie Presensi
## Sistem Informasi Presensi Karyawan Rumah Sakit Islam (RSI)

---

### 1. Lokasi Direktori Penyimpanan

File foto hasil swafoto (*selfie camera*) saat karyawan melakukan presensi masuk disimpan pada dua jalur direktori:

| Kategori | Lokasi Direktori (Path) | Keterangan |
| :--- | :--- | :--- |
| **Penyimpanan Fisik Asli (Server)** | `storage/app/public/absen/` | Folder tempat file fisik gambar disimpan oleh Laravel Storage disk `public`. |
| **Akses Publik Web (Symlink)** | `public/storage/absen/` | Tautan simbolik (*symbolic link*) yang menghubungkan folder public web ke storage agar foto dapat diakses browser. |

> **Path Absolut di Komputer:**
> - Direktori Fisik: `D:\laragon\www\ABSEN_RSI_BLADE\storage\app\public\absen\`
> - Direktori Symlink: `D:\laragon\www\ABSEN_RSI_BLADE\public\storage\absen\`

---

### 2. Format Penamaan File (*File Naming Convention*)

Setiap foto yang tersimpan diberi nama unik otomatis untuk menghindari tumpang tindih (*overwrite*) file antar karyawan maupun antar tanggal:

$$\text{Format: } \mathbf{absen\_\{NIK\}\_\{TIMESTAMP\}.\{ekstensi\}}$$

**Komponen Penamaan:**
- `absen_`: Awalan (*prefix*) penanda file presensi.
- `{NIK}`: Nomor Induk Karyawan yang sedang login (diambil dari `Auth::user()->nik`).
- `{TIMESTAMP}`: Waktu Unix dalam detik saat foto disimpan (`time()`).
- `{ekstensi}`: Format gambar hasil ekstrak base64 (umumnya `.jpeg` atau `.png`).

**Contoh Berkas yang Tersimpan di Sistem:**
- `absen_111111_1794982268.jpeg`
- `absen_222222_1787188269.jpeg`
- `absen_333333_1794982349.jpeg`
- `absen_444444_1794976502.jpeg`

---

### 3. Alur Logika Kode Program

Proses konversi dan penyimpanan foto dijalankan pada **`app/Http/Controllers/KaryawanController.php`** di dalam method `storeAbsen()`:

```php
// 1. Memisahkan header URI base64 dari data mentah gambar
$image_parts = explode(";base64,", $request->foto);

// 2. Mengambil tipe MIME gambar (misal: image/jpeg -> jpeg)
$image_type_aux = explode("image/", $image_parts[0]);
$image_type = $image_type_aux[1];

// 3. Men-decode string Base64 menjadi data biner gambar
$image_base64 = base64_decode($image_parts[1]);

// 4. Membentuk nama unik berkas foto
$namaFoto = 'absen_' . Auth::user()->nik . '_' . time() . '.' . $image_type;

// 5. Menyimpan data biner ke direktori 'absen/' di dalam disk public
Storage::disk('public')->put('absen/' . $namaFoto, $image_base64);

// 6. Menyimpan nama file ke tabel agenda_absen
AgendaAbsen::create([
    'agd_id'       => 1,
    'kary_nik'     => Auth::user()->nik,
    'agd_abs_date' => $waktuSekarang->format('Y-m-d'),
    'agd_abs_hour' => $jamMasuk,
    'divisi'       => Auth::user()->divisi,
    'shift'        => $shift,
    'keterangan'   => $request->keterangan,
    'status'       => $status,
    'foto'         => $namaFoto,            // <-- Kolom penyimpanan nama file
    'latitude'     => $request->latitude,
    'longitude'    => $request->longitude
]);
```

---

### 4. Pemetaan ke Basis Data (*Database Mapping*)

- **Nama Tabel:** `agenda_absen`
- **Kolom Target:** `foto` (bertipe `string` / `varchar`)
- **Isi Kolom:** Hanya menyimpan nama file (contoh: `absen_111111_1794982268.jpeg`), bukan data biner gambar mentah. Hal ini bertujuan menjaga ukuran basis data tetap ringan dan performa query tetap cepat.

---

### 5. Cara Menampilkan Foto di Tampilan Blade (View)

Untuk menampilkan foto di halaman web (misalnya pada Dashboard Admin atau Riwayat Karyawan), gunakan fungsi helper bawaan Laravel `asset()`:

```html
<!-- Menampilkan foto selfie karyawan -->
<img src="{{ asset('storage/absen/' . $absen->foto) }}" 
     alt="Foto Presensi {{ $absen->user->name ?? $absen->kary_nik }}" 
     class="img-thumbnail" 
     style="width: 120px; height: 120px; object-fit: cover;">
```

URL publik yang dihasilkan di browser:
```text
http://localhost/ABSEN_RSI_BLADE/public/storage/absen/absen_111111_1794982268.jpeg
```

---

### 6. Catatan Pemeliharaan & Troubleshooting

1. **Jika Foto Tidak Muncul di Browser:**
   Pastikan symlink storage telah aktif dengan menjalankan perintah:
   ```bash
   php artisan storage:link
   ```
2. **Kapasitas Penyimpanan:**
   Karena file foto di-generate setiap hari per karyawan, disarankan melakukan kompresi sisi klien (*client-side canvas resize*) sebelum submit atau menyiapkan skrip pengarsipan rutin untuk foto yang berusia lebih dari 1 tahun.
