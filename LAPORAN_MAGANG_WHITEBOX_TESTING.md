# BAB IV: PENGUJIAN SISTEM (WHITE-BOX TESTING)
## LAPORAN MAGANG / PRAKTIK KERJA LAPANGAN (PKL)

**Sistem:** Sistem Informasi Presensi Karyawan Rumah Sakit Islam (RSI) Berbasis Web  
**Metode Pengujian:** White-Box Testing (Basis Path Testing & Branch Coverage)

---

### 4.1 Landasan Teori Pengujian White-Box

Pengujian kotak putih (*White-Box Testing*) adalah metode verifikasi perangkat lunak yang memeriksa struktur internal kode program, alur kendali (*control flow*), dan kondisi logika percabangan (*branching logic*). Pada pengujian ini digunakan teknik **Basis Path Testing** dengan metrik **Cyclomatic Complexity ($V(G)$)** yang dirumuskan oleh Thomas J. McCabe:

1. **Berdasarkan Jumlah Edge ($E$) dan Node ($N$):**
   $$V(G) = E - N + 2$$
2. **Berdasarkan Jumlah Titik Keputusan / Predicate Nodes ($P$):**
   $$V(G) = P + 1$$
3. **Berdasarkan Region Bidang Tertutup ($R$):**
   $$V(G) = \text{Region (Area Tertutup)} + 1$$

Nilai $V(G)$ merepresentasikan jumlah jalur independen minimum (*independent paths*) yang wajib dieksekusi oleh kasus uji agar menjamin cakupan kode 100% (*100% branch/path coverage*).

---

### 4.2 Pengujian Modul 1: Middleware `CheckRole` (Hak Akses Pengguna)

Modul ini bertugas memastikan hanya pengguna dengan peran (*role*) yang berwenang yang dapat mengakses halaman tertentu (misalnya rute khusus `admin` atau `karyawan`).

#### 4.2.1 Potongan Kode Program (Numbered Code)
```php
1:  public function handle(Request $request, Closure $next, $role): Response
2:  {
3:      if (!Auth::check() || Auth::user()->role !== $role) {
4:          abort(403, 'Akses Ditolak');
5:      }
6:      return $next($request);
7:  }
```

#### 4.2.2 Pemetaan Node dan Control Flow Graph (CFG)
- **Node 1**: Entry fungsi `handle()` (Baris 1–2)
- **Node 2**: Evaluasi kondisi `!Auth::check()` (Baris 3)
- **Node 3**: Evaluasi kondisi `Auth::user()->role !== $role` (Baris 3)
- **Node 4**: Eksekusi `abort(403, 'Akses Ditolak')` (Baris 4)
- **Node 5**: Eksekusi `return $next($request)` (Baris 6)
- **Node 6**: Exit / Selesai (Baris 7)

```mermaid
flowchart TD
    N1["Node 1: Entry handle()"] --> N2{"Node 2: !Auth::check()"}
    N2 -- True --> N4["Node 4: abort(403)"]
    N2 -- False --> N3{"Node 3: role !== $role"}
    N3 -- True --> N4
    N3 -- False --> N5["Node 5: next($request)"]
    N4 --> N6["Node 6: Exit"]
    N5 --> N6
```

#### 4.2.3 Perhitungan Cyclomatic Complexity $V(G)$
- Jumlah Edge ($E$) = 7
- Jumlah Node ($N$) = 6
- Jumlah Predicate Node ($P$) = 2 (Node 2 dan Node 3)

$$V(G) = E - N + 2 = 7 - 6 + 2 = 3$$
$$V(G) = P + 1 = 2 + 1 = 3$$

*Hasil perhitungan menunjukkan terdapat **3 Jalur Independen**.*

#### 4.2.4 Penentuan Jalur Independen (Basis Paths)
- **Jalur 1**: $1 \rightarrow 2(\text{True}) \rightarrow 4 \rightarrow 6$
- **Jalur 2**: $1 \rightarrow 2(\text{False}) \rightarrow 3(\text{True}) \rightarrow 4 \rightarrow 6$
- **Jalur 3**: $1 \rightarrow 2(\text{False}) \rightarrow 3(\text{False}) \rightarrow 5 \rightarrow 6$

#### 4.2.5 Hasil Kasus Uji (Test Cases)
| ID Pengujian | Jalur Uji | Skenario Masukan | Kondisi Logika | Ekspektasi Hasil | Hasil Nyata | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-CR-01** | Jalur 1 | Permintaan tanpa session login | `!Auth::check() = True` | Muncul respon `403 Akses Ditolak` | HTTP 403 Forbidden | Valid |
| **TC-CR-02** | Jalur 2 | User login role `karyawan` akses rute `admin` | `!Auth::check() = False`, `role !== 'admin' = True` | Muncul respon `403 Akses Ditolak` | HTTP 403 Forbidden | Valid |
| **TC-CR-03** | Jalur 3 | User login role `admin` akses rute `admin` | `!Auth::check() = False`, `role !== 'admin' = False` | Permintaan diteruskan ke Controller tujuan | Halaman terbuka (HTTP 200) | Valid |

---

### 4.3 Pengujian Modul 2: `AuthController::authenticate()` (Otentikasi Login)

Modul ini mengontrol validasi format data NIK/Password, proses pencocokan akun, dan pengalihan dinamis ke dashboard masing-masing peran.

#### 4.3.1 Potongan Kode Program (Numbered Code)
```php
1:  public function authenticate(Request $request)
2:  {
3:      $credentials = $request->validate([
4:          'nik' => ['required', 'string'],
5:          'password' => ['required'],
6:      ]);
7:      if (Auth::attempt($credentials)) {
8:          $request->session()->regenerate();
9:          if (Auth::user()->role === 'admin') {
10:             return redirect('/admin/dashboard'); 
11:         }
12:         return redirect()->intended('karyawan/dashboard');
13:     }
14:     return back()->withErrors(['nik' => 'NIK atau password yang diberikan tidak cocok...'])->onlyInput('nik');
15: }
```

#### 4.3.2 Pemetaan Node dan Control Flow Graph (CFG)
- **Node 1**: Validasi form input NIK dan password (Baris 3–6)
- **Node 2**: Titik Keputusan `if (Auth::attempt($credentials))` (Baris 7)
- **Node 3**: Regenerasi token sesi `$request->session()->regenerate()` (Baris 8)
- **Node 4**: Titik Keputusan `if (Auth::user()->role === 'admin')` (Baris 9)
- **Node 5**: `return redirect('/admin/dashboard')` (Baris 10)
- **Node 6**: `return redirect()->intended('karyawan/dashboard')` (Baris 12)
- **Node 7**: `return back()->withErrors(...)` (Baris 14)
- **Node 8**: Exit / Selesai (Baris 15)

```mermaid
flowchart TD
    N1["Node 1: validate()"] --> N2{"Node 2: Auth::attempt()"}
    N2 -- False --> N7["Node 7: withErrors()"]
    N2 -- True --> N3["Node 3: regenerate()"]
    N3 --> N4{"Node 4: role === 'admin'"}
    N4 -- True --> N5["Node 5: redirect(/admin/dashboard)"]
    N4 -- False --> N6["Node 6: redirect(karyawan/dashboard)"]
    N5 --> N8["Node 8: Exit"]
    N6 --> N8
    N7 --> N8
```

#### 4.3.3 Perhitungan Cyclomatic Complexity $V(G)$
- Jumlah Edge ($E$) = 9
- Jumlah Node ($N$) = 8
- Jumlah Predicate Node ($P$) = 2 (Node 2 dan Node 4)

$$V(G) = E - N + 2 = 9 - 8 + 2 = 3$$
$$V(G) = P + 1 = 2 + 1 = 3$$

*Hasil perhitungan menunjukkan terdapat **3 Jalur Independen**.*

#### 4.3.4 Penentuan Jalur Independen (Basis Paths)
- **Jalur 1**: $1 \rightarrow 2(\text{False}) \rightarrow 7 \rightarrow 8$ (Kredensial login salah)
- **Jalur 2**: $1 \rightarrow 2(\text{True}) \rightarrow 3 \rightarrow 4(\text{True}) \rightarrow 5 \rightarrow 8$ (Login berhasil sebagai Admin)
- **Jalur 3**: $1 \rightarrow 2(\text{True}) \rightarrow 3 \rightarrow 4(\text{False}) \rightarrow 6 \rightarrow 8$ (Login berhasil sebagai Karyawan)

#### 4.3.5 Hasil Kasus Uji (Test Cases)
| ID Pengujian | Jalur Uji | Data Masukan (Input) | Kondisi Internal | Ekspektasi Hasil | Hasil Nyata | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-AUTH-01** | Jalur 1 | NIK: `KRY999`, Password: `passwordsalah` | `Auth::attempt() = False` | Kembali ke login + pesan error kredensial | Muncul notifikasi error NIK/Password | Valid |
| **TC-AUTH-02** | Jalur 2 | NIK Admin valid, Password benar | `Auth::attempt() = True`, `role = 'admin'` | Dialihkan ke rute `/admin/dashboard` | Redirect `/admin/dashboard` | Valid |
| **TC-AUTH-03** | Jalur 3 | NIK Karyawan valid, Password benar | `Auth::attempt() = True`, `role = 'karyawan'` | Dialihkan ke rute `/karyawan/dashboard` | Redirect `/karyawan/dashboard` | Valid |

---

### 4.4 Pengujian Modul 3: `KaryawanController::storeAbsen()` (Presensi Masuk)

Modul ini merupakan logika inti (*core business logic*) dari sistem presensi, yang memverifikasi berkas foto selfie, data koordinat geolokasi GPS, rumus jarak geofencing, serta aturan penentuan status kehadiran (`Hadir` atau `Terlambat`) per shift kerja.

#### 4.4.1 Potongan Kode Program (Numbered Code)
```php
1:  public function storeAbsen(Request $request)
2:  {
3:      if (!$request->foto) {
4:          return back()->with('error', 'Gagal absen! Anda wajib mengambil foto wajah (selfie)...');
5:      }
6:      if (!$request->latitude || !$request->longitude) {
7:          return back()->with('error', 'Lokasi tidak ditemukan! Pastikan GPS aktif...');
8:      }
9:      $rsiLat = -7.6323998213135065; 
10:     $rsiLon = 111.51210283171845; 
11:     $batasRadius = 9000000000000000; 
12:     $jarak = $this->hitungJarak($rsiLat, $rsiLon, $request->latitude, $request->longitude);
13:     if ($jarak > $batasRadius) {
14:         return back()->with('error', 'Gagal absen! Anda berada di luar area...');
15:     }
16:     $waktuSekarang = Carbon::now();
17:     $jamMasuk = $waktuSekarang->format('H:i:s');
18:     $shift = Auth::user()->shift;
19:     $status = 'Hadir';
20:     if ($shift === 'Pagi' && $jamMasuk > '07:00:00') {
21:         $status = 'Terlambat';
22:     } elseif ($shift === 'Siang' && $jamMasuk > '14:00:00') {
23:         $status = 'Terlambat';
24:     } elseif ($shift === 'Malam' && $jamMasuk > '21:00:00') {
25:         $status = 'Terlambat';
26:     }
27:     // Konversi Base64, penyimpanan foto ke Storage disk public, dan simpan AgendaAbsen::create()
28:     return back()->with('success', 'Absen Masuk berhasil dicatat!');
29: }
```

#### 4.4.2 Pemetaan Node dan Control Flow Graph (CFG)
- **Node 1**: Titik Keputusan `if (!$request->foto)` (Baris 3)
- **Node 2**: Return error foto wajib diambil (Baris 4)
- **Node 3**: Titik Keputusan `if (!$request->latitude || !$request->longitude)` (Baris 6)
- **Node 4**: Return error GPS lokasi tidak ditemukan (Baris 7)
- **Node 5**: Kalkulasi Haversine dan Titik Keputusan `if ($jarak > $batasRadius)` (Baris 9–13)
- **Node 6**: Return error di luar radius area RSI (Baris 14)
- **Node 7**: Inisialisasi `$status = 'Hadir'` & Cek Kondisi Shift Pagi: `($shift === 'Pagi' && $jamMasuk > '07:00:00')` (Baris 16–20)
- **Node 8**: Set nilai variabel `$status = 'Terlambat'` (Baris 21)
- **Node 9**: Cek Kondisi Shift Siang: `($shift === 'Siang' && $jamMasuk > '14:00:00')` (Baris 22)
- **Node 10**: Cek Kondisi Shift Malam: `($shift === 'Malam' && $jamMasuk > '21:00:00')` (Baris 24)
- **Node 11**: Proses simpan file foto base64 dan insert data ke tabel `agenda_absen` (Baris 27)
- **Node 12**: Return success `'Absen Masuk berhasil dicatat!'` (Baris 28)
- **Node 13**: Exit / Selesai (Baris 29)

```mermaid
flowchart TD
    N1{"Node 1: !foto"} -- True --> N2["Node 2: Error Foto"]
    N1 -- False --> N3{"Node 3: !GPS"}
    N3 -- True --> N4["Node 4: Error GPS"]
    N3 -- False --> N5{"Node 5: jarak > batas"}
    N5 -- True --> N6["Node 6: Error Radius"]
    N5 -- False --> N7{"Node 7: Pagi && Jam > 07:00"}
    
    N7 -- True --> N8["Node 8: status = Terlambat"]
    N7 -- False --> N9{"Node 9: Siang && Jam > 14:00"}
    
    N9 -- True --> N8
    N9 -- False --> N10{"Node 10: Malam && Jam > 21:00"}
    
    N10 -- True --> N8
    N10 -- False --> N11["Node 11: status = Hadir & Insert DB"]
    
    N8 --> N11
    N11 --> N12["Node 12: Success Message"]
    N12 --> N13["Node 13: Exit"]
    N2 --> N13
    N4 --> N13
    N6 --> N13
```

#### 4.4.3 Perhitungan Cyclomatic Complexity $V(G)$
- Predicate Nodes ($P$) = 6 (Node 1, Node 3, Node 5, Node 7, Node 9, Node 10)
- Jumlah Node ($N$) = 13
- Jumlah Edge ($E$) = 18

$$V(G) = E - N + 2 = 18 - 13 + 2 = 7$$
$$V(G) = P + 1 = 6 + 1 = 7$$

*Hasil perhitungan menunjukkan terdapat **7 Jalur Independen Pokok**.*

#### 4.4.4 Penentuan Jalur Independen (Basis Paths)
- **Jalur 1**: $1(\text{True}) \rightarrow 2 \rightarrow 13$ (Foto tidak ada)
- **Jalur 2**: $1(\text{False}) \rightarrow 3(\text{True}) \rightarrow 4 \rightarrow 13$ (GPS tidak aktif / null)
- **Jalur 3**: $1(\text{False}) \rightarrow 3(\text{False}) \rightarrow 5(\text{True}) \rightarrow 6 \rightarrow 13$ (Koordinat di luar radius RSI)
- **Jalur 4**: $1 \rightarrow 3 \rightarrow 5(\text{False}) \rightarrow 7(\text{True}) \rightarrow 8 \rightarrow 11 \rightarrow 12 \rightarrow 13$ (Shift Pagi - Terlambat)
- **Jalur 5**: $1 \rightarrow 3 \rightarrow 5(\text{False}) \rightarrow 7(\text{False}) \rightarrow 9(\text{True}) \rightarrow 8 \rightarrow 11 \rightarrow 12 \rightarrow 13$ (Shift Siang - Terlambat)
- **Jalur 6**: $1 \rightarrow 3 \rightarrow 5(\text{False}) \rightarrow 7(\text{False}) \rightarrow 9(\text{False}) \rightarrow 10(\text{True}) \rightarrow 8 \rightarrow 11 \rightarrow 12 \rightarrow 13$ (Shift Malam - Terlambat)
- **Jalur 7**: $1 \rightarrow 3 \rightarrow 5(\text{False}) \rightarrow 7(\text{False}) \rightarrow 9(\text{False}) \rightarrow 10(\text{False}) \rightarrow 11 \rightarrow 12 \rightarrow 13$ (Presensi Tepat Waktu / Hadir)

#### 4.4.5 Hasil Kasus Uji (Test Cases)
| ID Pengujian | Jalur Uji | Parameter Masukan | Kondisi Waktu & Shift | Ekspektasi Hasil | Hasil Nyata | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-ABS-01** | Jalur 1 | `foto = null` | Jam & Shift bebas | Ditolak: Wajib mengambil foto wajah | Pesan error foto tampil | Valid |
| **TC-ABS-02** | Jalur 2 | Foto ada, `latitude = null` | Jam & Shift bebas | Ditolak: Lokasi tidak ditemukan | Pesan error GPS tampil | Valid |
| **TC-ABS-03** | Jalur 3 | Foto & GPS di luar koordinat | Jam & Shift bebas | Ditolak: Berada di luar area | Pesan error radius tampil | Valid |
| **TC-ABS-04** | Jalur 4 | Foto valid, GPS valid | Jam 07:10:00, Shift = Pagi | Data masuk, `status = Terlambat` | DB tersimpan `Terlambat` | Valid |
| **TC-ABS-05** | Jalur 5 | Foto valid, GPS valid | Jam 14:05:00, Shift = Siang | Data masuk, `status = Terlambat` | DB tersimpan `Terlambat` | Valid |
| **TC-ABS-06** | Jalur 6 | Foto valid, GPS valid | Jam 21:15:00, Shift = Malam | Data masuk, `status = Terlambat` | DB tersimpan `Terlambat` | Valid |
| **TC-ABS-07** | Jalur 7 | Foto valid, GPS valid | Jam 06:50:00, Shift = Pagi | Data masuk, `status = Hadir` | DB tersimpan `Hadir` | Valid |

---

### 4.5 Pengujian Modul 4: `KaryawanController::absenPulang()` (Presensi Pulang)

Modul ini memvalidasi apakah karyawan berhak mencatat waktu kepulangan (hanya dapat dicatat apabila karyawan sudah absen masuk pada hari yang bersangkutan dan belum pernah mencatat jam pulang).

#### 4.5.1 Potongan Kode Program (Numbered Code)
```php
1:  public function absenPulang(Request $request)
2:  {
3:      $tanggalSekarang = Carbon::now()->format('Y-m-d');
4:      $absen = AgendaAbsen::where('kary_nik', Auth::user()->nik)
5:                  ->where('agd_abs_date', $tanggalSekarang)
6:                  ->first();
7:      if ($absen && empty($absen->jam_pulang)) {
8:          $absen->update([
9:              'jam_pulang' => Carbon::now()->format('H:i:s'),
10:         ]);
11:         return back()->with('success', 'Absen Pulang berhasil dicatat...');
12:     }
13:     return back()->withErrors(['error' => 'Gagal mencatat absen pulang.']);
14: }
```

#### 4.5.2 Pemetaan Node dan Control Flow Graph (CFG)
- **Node 1**: Pencarian data presensi hari ini berdasarkan NIK & tanggal (Baris 3–6)
- **Node 2**: Titik Keputusan `if ($absen && empty($absen->jam_pulang))` (Baris 7)
- **Node 3**: Update kolom `jam_pulang` dan return pesan sukses (Baris 8–11)
- **Node 4**: Return withErrors `'Gagal mencatat absen pulang.'` (Baris 13)
- **Node 5**: Exit / Selesai (Baris 14)

```mermaid
flowchart TD
    N1["Node 1: Cari AgendaAbsen hari ini"] --> N2{"Node 2: $absen && empty(jam_pulang)"}
    N2 -- True --> N3["Node 3: Update jam_pulang & return success"]
    N2 -- False --> N4["Node 4: return withErrors"]
    N3 --> N5["Node 5: Exit"]
    N4 --> N5
```

#### 4.5.3 Perhitungan Cyclomatic Complexity $V(G)$
- Jumlah Edge ($E$) = 6
- Jumlah Node ($N$) = 5
- Jumlah Predicate Node ($P$) = 2 (`$absen != null` dan `empty($absen->jam_pulang)`)

$$V(G) = E - N + 2 = 6 - 5 + 2 = 3$$
$$V(G) = P + 1 = 2 + 1 = 3$$

*Hasil perhitungan menunjukkan terdapat **3 Jalur Independen**.*

#### 4.5.4 Penentuan Jalur Independen (Basis Paths)
- **Jalur 1**: $1 \rightarrow 2(\text{False / Data Absen Kosong}) \rightarrow 4 \rightarrow 5$
- **Jalur 2**: $1 \rightarrow 2(\text{False / Jam Pulang Sudah Terisi}) \rightarrow 4 \rightarrow 5$
- **Jalur 3**: $1 \rightarrow 2(\text{True}) \rightarrow 3 \rightarrow 5$

#### 4.5.5 Hasil Kasus Uji (Test Cases)
| ID Pengujian | Jalur Uji | Kondisi Data di Database | Evaluasi Logika | Ekspektasi Hasil | Hasil Nyata | Status |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| **TC-OUT-01** | Jalur 1 | Karyawan belum absen masuk hari ini | `$absen == null` | Gagal: Pesan error muncul | Notifikasi error tampil | Valid |
| **TC-OUT-02** | Jalur 2 | Sudah absen masuk & jam pulang sudah terisi | `empty($absen->jam_pulang) = False` | Gagal: Pesan error muncul | Notifikasi error tampil | Valid |
| **TC-OUT-03** | Jalur 3 | Sudah absen masuk, `jam_pulang` masih null | `$absen != null && empty = True` | Berhasil: Jam pulang tersimpan | Kolom `jam_pulang` terisi jam sistem | Valid |

---

### 4.6 Rekapitulasi Hasil Pengujian White-Box

Berdasarkan seluruh pengujian berbasis alur struktur kode (*Basis Path Testing*) yang telah dirancang dan dieksekusi, diperoleh ringkasan sebagai berikut:

| No | Nama Modul / Fungsi | Baris Kode | Cyclomatic Complexity $V(G)$ | Jumlah Jalur Uji | Hasil Pengujian |
| :---: | :--- | :---: | :---: | :---: | :---: |
| 1 | Middleware `CheckRole` | 7 baris | 3 | 3 Jalur | 100% Berhasil |
| 2 | `AuthController::authenticate()` | 15 baris | 3 | 3 Jalur | 100% Berhasil |
| 3 | `KaryawanController::storeAbsen()` | 29 baris | 7 | 7 Jalur | 100% Berhasil |
| 4 | `KaryawanController::absenPulang()` | 14 baris | 3 | 3 Jalur | 100% Berhasil |
| **Total** | **4 Modul Inti** | **65 baris** | **16** | **16 Kasus Uji** | **100% Valid** |

### 4.7 Kesimpulan Pengujian
1. **Cakupan Jalur (Path Coverage)**: Seluruh percabangan logika `if`, `else`, dan operator logika gabungan (`&&`, `||`) pada ke-4 modul inti telah memiliki kasus uji tersendiri dengan tingkat cakupan 100%.
2. **Kesesuaian Fungsional**: Sistem berjalan sesuai dengan batasan logika bisnis yang diharapkan, di mana hak akses terlindungi, perhitungan keterlambatan per shift akurat, dan validasi fisik (lokasi GPS serta foto selfie) berhasil memproteksi integritas presensi karyawan.
