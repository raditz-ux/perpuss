<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $status = $request->input('status');

        $query = DB::table('peminjaman')
            ->join('user', 'peminjaman.UserID', '=', 'user.UserID')
            ->join('buku', 'peminjaman.BukuID', '=', 'buku.BukuID')
            /* Berdasarkan migrasi Anda, nama tabel kemungkinan 'kategori'
               dan kolom kategori kemungkinan ada di tabel 'buku'
            */
            ->leftJoin('kategori', 'buku.KategoriID', '=', 'kategori.KategoriID') 
            ->select(
                'peminjaman.*', 
                'user.NamaLengkap', 
                'buku.JudulBuku', 
                'kategori.NamaKategori' 
            );

        if ($startDate) {
            $query->whereDate('peminjaman.TanggalPeminjaman', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('peminjaman.TanggalPeminjaman', '<=', $endDate);
        }

        if ($status) {
            $query->where('peminjaman.StatusPeminjaman', $status);
        }

        $data = $query->orderBy('peminjaman.TanggalPeminjaman', 'desc')->get();

        return view('admin.laporan', compact('data'));
    }
}