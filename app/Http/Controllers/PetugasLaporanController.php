<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PetugasLaporanController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil data filter dari URL
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');

        // 2. Query dasar dengan Join
        $query = DB::table('peminjaman')
            ->join('user', 'peminjaman.UserID', '=', 'user.UserID')
            ->join('buku', 'peminjaman.BukuID', '=', 'buku.BukuID')
            ->leftJoin('kategori', 'buku.KategoriID', '=', 'kategori.KategoriID') 
            ->select(
                'peminjaman.*', 
                'user.NamaLengkap', 
                'buku.JudulBuku', 
                'kategori.NamaKategori' 
            );

        // 3. Logika Filter
        if ($startDate) {
            $query->whereDate('peminjaman.TanggalPeminjaman', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('peminjaman.TanggalPeminjaman', '<=', $endDate);
        }
        if ($status) {
            $query->where('peminjaman.StatusPeminjaman', $status);
        }

        // 4. Ambil data urut terbaru
        $data = $query->orderBy('peminjaman.TanggalPeminjaman', 'desc')->get();

        return view('petugas.laporan', compact('data'));
    }
}