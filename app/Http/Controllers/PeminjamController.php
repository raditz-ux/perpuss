<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Models\KoleksiPribadi;
use App\Models\UlasanBuku;
use Illuminate\Support\Facades\Auth;

class PeminjamController extends Controller
{
    /**
     * DASHBOARD PEMINJAM
     * Menampilkan ulasan terbaru dari berbagai pengguna sebagai rekomendasi.
     */
    public function index()
    {
        $ulasan = UlasanBuku::join('user', 'ulasanbuku.UserID', '=', 'user.UserID')
            ->join('buku', 'ulasanbuku.BukuID', '=', 'buku.BukuID')
            ->join('kategori', 'buku.KategoriID', '=', 'kategori.KategoriID')
            ->select(
                'user.NamaLengkap',
                'buku.JudulBuku',
                'kategori.NamaKategori',
                'ulasanbuku.Ulasan',
                'ulasanbuku.Rating'
            )
            ->latest('ulasanbuku.created_at')
            ->take(6)
            ->get();

        return view('peminjam.dashboard', compact('ulasan'));
    }

    /**
     * KATALOG BUKU
     */
    public function pinjamBuku()
    {
        $buku = Buku::with('kategori')->get();
        return view('peminjam.pinjam', compact('buku'));
    }

    /**
     * FORM KONFIRMASI PINJAM
     */
    public function formPinjam($id)
    {
        $buku = Buku::with('kategori')->findOrFail($id);
        return view('peminjam.form_pinjam', compact('buku'));
    }

    /**
     * SIMPAN TRANSAKSI PEMINJAMAN
     * Alur: Peminjam memilih tanggal kembali -> Status 'Pending' -> Tunggu ACC Petugas.
     */
    public function storePinjam(Request $request)
    {
        $request->validate([
            'BukuID' => 'required|exists:buku,BukuID',
            'TanggalPengembalian' => 'required|date|after:today'
        ]);

        Peminjaman::create([
            'UserID'              => Auth::user()->UserID,
            'BukuID'              => $request->BukuID,
            'TanggalPeminjaman'   => null, // Diisi otomatis oleh Petugas saat ACC
            'TanggalPengembalian' => $request->TanggalPengembalian,
            'StatusPeminjaman'    => 'Pending'
        ]);

        return redirect('/peminjam/riwayat')->with('success', 'Permintaan pinjam terkirim. Mohon tunggu konfirmasi petugas.');
    }

    /**
     * RIWAYAT PEMINJAMAN
     */
    public function riwayat()
    {
        $data = Peminjaman::join('buku', 'peminjaman.BukuID', '=', 'buku.BukuID')
            ->join('kategori', 'buku.KategoriID', '=', 'kategori.KategoriID')
            ->where('peminjaman.UserID', Auth::user()->UserID)
            ->select(
                'peminjaman.*', 
                'buku.JudulBuku', 
                'buku.Penulis', 
                'kategori.NamaKategori'
            )
            ->latest('peminjaman.PeminjamanID')
            ->get();

        return view('peminjam.riwayat', compact('data'));
    }

    /**
     * PROSES PENGEMBALIAN BUKU OLEH USER
     */
    public function kembalikan($id)
    {
        $peminjaman = Peminjaman::where('PeminjamanID', $id)
                                ->where('UserID', Auth::user()->UserID)
                                ->firstOrFail();
        
        $peminjaman->update([
            'StatusPeminjaman' => 'Dikembalikan'
        ]);

        return back()->with('success', 'Buku telah berhasil dikembalikan!');
    }

    /**
     * DAFTAR KOLEKSI PRIBADI
     */
    public function koleksi()
    {
        $data = KoleksiPribadi::join('buku', 'koleksipribadi.BukuID', '=', 'buku.BukuID')
            ->join('kategori', 'buku.KategoriID', '=', 'kategori.KategoriID')
            ->where('koleksipribadi.UserID', Auth::user()->UserID)
            ->select('koleksipribadi.KoleksiID', 'buku.*', 'kategori.NamaKategori')
            ->get();

        return view('peminjam.koleksi', compact('data'));
    }

    /**
     * TAMBAH KE KOLEKSI (WISHLIST)
     */
    public function tambahKoleksi($id)
    {
        $exists = KoleksiPribadi::where('UserID', Auth::user()->UserID)
                                ->where('BukuID', $id)
                                ->exists();

        if (!$exists) {
            KoleksiPribadi::create([
                'UserID' => Auth::user()->UserID,
                'BukuID' => $id
            ]);
            return back()->with('success', 'Berhasil ditambahkan ke koleksi!');
        }

        return back()->with('info', 'Buku sudah ada di koleksi Anda.');
    }

    /**
     * DAFTAR ULASAN SAYA
     */
    public function ulasan()
    {
        $data = UlasanBuku::join('buku', 'ulasanbuku.BukuID', '=', 'buku.BukuID')
            ->join('kategori', 'buku.KategoriID', '=', 'kategori.KategoriID')
            ->where('ulasanbuku.UserID', Auth::user()->UserID)
            ->select('ulasanbuku.*', 'buku.JudulBuku', 'kategori.NamaKategori')
            ->latest()
            ->get();

        return view('peminjam.ulasan', compact('data'));
    }

    /**
     * SIMPAN ULASAN BARU
     */
    public function storeUlasan(Request $request)
    {
        $request->validate([
            'BukuID' => 'required|exists:buku,BukuID',
            'Ulasan' => 'required|string',
            'Rating' => 'required|integer|min:1|max:5'
        ]);

        UlasanBuku::create([
            'UserID' => Auth::user()->UserID,
            'BukuID' => $request->BukuID,
            'Ulasan' => $request->Ulasan,
            'Rating' => $request->Rating
        ]);

        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}