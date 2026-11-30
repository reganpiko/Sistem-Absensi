<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AgendaAbsen;
use App\Models\User;
use App\Exports\RekapAbsenExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = AgendaAbsen::with('user');

        // 1. Logika Filter Tanggal
        if ($request->tanggal_awal && $request->tanggal_akhir) {
    $query->whereBetween('agd_abs_date', [$request->tanggal_awal, $request->tanggal_akhir]);
    }

        // 2. Logika Filter Nama
        if ($request->filled('nama')) {
            $nikKaryawan = User::where('name', 'like', '%' . $request->nama . '%')->pluck('nik');
            $query->whereIn('kary_nik', $nikKaryawan);
        }

        // Eksekusi query
        $semuaAbsen = $query->orderBy('agd_abs_date', 'desc')->orderBy('agd_abs_hour', 'desc')->get();
        
        return view('admin.dashboard', compact('semuaAbsen'));
    }

    public function exportExcel(Request $request)
    {
        // Melempar parameter pencarian ke dalam class Export
        return Excel::download(
            new RekapAbsenExport($request->tanggal_awal, $request->tanggal_akhir, $request->nama), 
            'Rekap_Absensi_Karyawan.xlsx'
        );
    }
}