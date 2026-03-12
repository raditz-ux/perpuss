<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\UlasanBuku;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PetugasController extends Controller
{
    /**
     * 1. DASHBOARD PETUGAS
     */
    public function index()
    {
        // Mengambil ulasan buku terbaru
        $ulasan = UlasanBuku::join('user', 'ulasanbuku.UserID', '=', 'user.UserID')
            ->join('buku', 'ulasanbuku.BukuID', '=', 'buku.BukuID')
            ->leftJoin('kategori', 'buku.KategoriID', '=', 'kategori.KategoriID')
            ->select(
                'user.NamaLengkap',
                'buku.JudulBuku',
                'kategori.NamaKategori',
                'ulasanbuku.Ulasan',
                'ulasanbuku.Rating',
                'ulasanbuku.created_at'
            )
            ->latest('ulasanbuku.created_at')
            ->take(5)
            ->get();

        // Mengambil data buku terbaru
        $buku_terbaru = Buku::leftJoin('kategori', 'buku.KategoriID', '=', 'kategori.KategoriID')
            ->select('buku.*', 'kategori.NamaKategori')
            ->latest('buku.BukuID')
            ->take(5)
            ->get();
            
        // Statistik Card
        $count = [
            'buku' => Buku::count(),
            'pinjam' => Peminjaman::where('StatusPeminjaman', 'Dipinjam')->count(),
            'ulasan' => UlasanBuku::count(),
        ];

        return view('petugas.dashboard', compact('ulasan', 'buku_terbaru', 'count'));
    }

    /**
     * 2. HALAMAN LAPORAN / DAFTAR PEMINJAMAN
     */
    public function laporan()
    {
        $data = Peminjaman::join('buku', 'peminjaman.BukuID', '=', 'buku.BukuID')
            ->join('user', 'peminjaman.UserID', '=', 'user.UserID')
            ->select(
                'peminjaman.PeminjamanID', 
                'user.NamaLengkap',
                'buku.JudulBuku',
                'peminjaman.TanggalPeminjaman',
                'peminjaman.TanggalPengembalian',
                'peminjaman.StatusPeminjaman'
            )
            ->latest('peminjaman.PeminjamanID')
            ->get();

        return view('petugas.laporan', compact('data'));
    }

    /**
     * 3. PROSES PERSETUJUAN (ACC)
     */
    public function acc($id)
    {
        $data = Peminjaman::findOrFail($id);
        
        $data->update([
            'TanggalPeminjaman' => Carbon::now()->toDateString(),
            'StatusPeminjaman'  => 'Dipinjam'
        ]);

        return redirect()->back()->with('success', 'Peminjaman telah disetujui!');
    }

    /**
     * 4. PROSES TOLAK (REJECT)
     */
    public function reject($id)
    {
        $data = Peminjaman::findOrFail($id);
        
        $data->update([
            'StatusPeminjaman' => 'Ditolak'
        ]);

        return redirect()->back()->with('success', 'Permintaan peminjaman telah ditolak.');
    }

    /**
     * 5. PROSES SELESAI (BUKU KEMBALI)
     */
    public function selesai($id)
    {
        $data = Peminjaman::findOrFail($id);
        
        $data->update([
            'TanggalPengembalian' => Carbon::now()->toDateString(), // Mencatat tanggal pengembalian aktual
            'StatusPeminjaman'    => 'Selesai'
        ]);

        return redirect()->back()->with('success', 'Buku telah dinyatakan kembali (Selesai).');
    }
}