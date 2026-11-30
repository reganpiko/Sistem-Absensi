<?php

namespace App\Exports;

use App\Models\AgendaAbsen;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Worksheet\BaseDrawing;

// Class Tambahan Wajib Untuk Fitur Gambar & Desain Excel
use Maatwebsite\Excel\Concerns\WithDrawings;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class RekapAbsenExport implements FromCollection, WithHeadings, WithMapping, WithDrawings, WithEvents
{
    protected $tanggal_awal;
    protected $tanggal_akhir;
    protected $nama;
    
    // Variabel untuk menampung data agar tidak query 2 kali
    protected $dataAbsen; 

    public function __construct($tanggal_awal, $tanggal_akhir, $nama)
    {
        $this->tanggal_awal = $tanggal_awal;
        $this->tanggal_akhir = $tanggal_akhir;
        $this->nama = $nama;
    }

    public function collection(): Collection
    {
        $query = AgendaAbsen::query();

        if ($this->tanggal_awal && $this->tanggal_akhir) {
            $query->whereBetween('agd_abs_date', [$this->tanggal_awal, $this->tanggal_akhir]);
        }
        if ($this->nama) {
            $nikKaryawan = User::where('name', 'like', '%' . $this->nama . '%')->pluck('nik');
            $query->whereIn('kary_nik', $nikKaryawan);
        }

        // Simpan data ke memori agar bisa dipakai lagi 
        $this->dataAbsen = $query->orderBy('agd_abs_date', 'desc')->orderBy('agd_abs_hour', 'desc')->get();
        return $this->dataAbsen;
    }

    public function headings(): array
    {
        return [
            'NIK Karyawan', 'Nama Karyawan', 'Tanggal', 'Shift', 'Jam Masuk', 'Jam Pulang', 'Status Kehadiran', 'Titik Lokasi', 'Foto Wajah'
        ];
    }

    public function map($absen): array
    {
        $namaKaryawan = User::where('nik', $absen->kary_nik)->value('name') ?? 'Tanpa Nama';

        return [
            $absen->kary_nik,
            $namaKaryawan,
            $absen->agd_abs_date, 
            $absen->shift,
            $absen->agd_abs_hour, 
            $absen->jam_pulang,
            $absen->status,
            $absen->latitude . ', ' . $absen->longitude,
            '' // dikosongkan teksnya sebagai wadah menempelkan gambar
        ];
    }

    // -----------------------------------------------------------
    // FUNGSI 1: MENGGAMBAR FOTO DI DALAM EXCEL
    // -----------------------------------------------------------
    public function drawings(): BaseDrawing|array
    {
        $drawings = [];
        
        foreach ($this->dataAbsen as $index => $absen) {
            // Mencari letak file fisik gambar di dalam server/komputer
            $fotoMasuk = $absen->fotoAbsen->where('jenis_absen', 'Masuk')->first();
            $path = $fotoMasuk ? storage_path('app/private/' . $fotoMasuk->path_file) : null;

            // Jika nama fotonya ada di database DAN file-nya benar-benar ada di folder
            if ($path && file_exists($path)) {
                $drawing = new Drawing();
                $drawing->setName('Foto Karyawan');
                $drawing->setDescription('Bukti Absen');
                $drawing->setPath($path); 
                $drawing->setHeight(60); // Tinggi gambar di-resize jadi 60 pixel
                
                // Menentukan posisi gambar: Kolom I, Baris mulai dari 2
                $drawing->setCoordinates('I' . ($index + 2)); 
                $drawing->setOffsetX(10); // Memberi jarak tepi sedikit agar rapi
                $drawing->setOffsetY(10);
                
                $drawings[] = $drawing;
            }
        }
        
        return $drawings;
    }

    // -----------------------------------------------------------
    // FUNGSI 2: MELEBARKAN BARIS & KOLOM AGAR GAMBAR MUAT
    // -----------------------------------------------------------
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                

                $sheet->getColumnDimension('I')->setWidth(15);

                foreach ($this->dataAbsen as $index => $absen) {
                    $sheet->getRowDimension($index + 2)->setRowHeight(75);
                }
            },
        ];
    }
}