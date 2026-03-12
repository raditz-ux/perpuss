<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\UlasanBuku;
use App\Models\Kategori;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /* --- DASHBOARD --- */
    public function dashboard()
    {
        $totalBuku = Buku::count();
        $totalUser = User::where('role', 'peminjam')->count();
        $totalPinjam = Peminjaman::where('StatusPeminjaman', 'Dipinjam')->count();

        $ulasan = UlasanBuku::join('user', 'ulasanbuku.UserID', '=', 'user.UserID')
            ->join('buku', 'ulasanbuku.BukuID', '=', 'buku.BukuID')
            ->join('kategori', 'buku.KategoriID', '=', 'kategori.KategoriID') 
            ->select(
                'user.NamaLengkap',
                'buku.JudulBuku',
                'kategori.NamaKategori as KategoriBuku',
                'ulasanbuku.Ulasan',
                'ulasanbuku.Rating'
            )
            ->latest('ulasanbuku.created_at')
            ->take(5)
            ->get();

        $kategoris = Kategori::all();

        return view('admin.dashboard', compact('totalBuku', 'totalUser', 'totalPinjam', 'ulasan', 'kategoris'));
    }

    /* --- MANAJEMEN KATEGORI BUKU --- */
    public function kategori()
    {
        $data = Kategori::all();
        return view('admin.kategori', compact('data'));
    }

    public function storeKategori(Request $request)
    {
        $request->validate(['NamaKategori' => 'required']);
        Kategori::create(['NamaKategori' => $request->NamaKategori]);
        return redirect('/admin/kategori')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function updateKategori(Request $request, $id)
    {
        $request->validate(['NamaKategori' => 'required']);
        Kategori::where('KategoriID', $id)->update([
            'NamaKategori' => $request->NamaKategori
        ]);
        return redirect('/admin/kategori')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function deleteKategori($id)
    {
        Kategori::where('KategoriID', $id)->delete();
        return redirect('/admin/kategori')->with('success', 'Kategori berhasil dihapus!');
    }

    /* --- MANAJEMEN DATA BUKU (CRUD) --- */
    public function databuku()
    {
        $data = Buku::with('kategori')->get();
        return view('admin.databuku', compact('data'));
    }

    public function tambahbuku()
    {
        $kategori = Kategori::all();
        return view('admin.tambahbuku', compact('kategori'));
    }

    public function simpanbuku(Request $request)
    {
        $request->validate([
            'KategoriID'  => 'required',
            'JudulBuku'   => 'required',
            'Penulis'     => 'required',
            'Penerbit'    => 'required',
            'TahunTerbit' => 'required|numeric',
        ]);

        Buku::create($request->all());
        return redirect('/admin/buku')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function editbuku($id)
    {
        $buku = Buku::findOrFail($id);
        $kategori = Kategori::all();
        return view('admin.edit_buku', compact('buku', 'kategori'));
    }

    public function updatebuku(Request $request, $id)
    {
        $request->validate([
            'KategoriID'  => 'required',
            'JudulBuku'   => 'required',
            'Penulis'     => 'required',
            'Penerbit'    => 'required',
            'TahunTerbit' => 'required|numeric',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->all());

        return redirect('/admin/buku')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function hapusbuku($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();
        return redirect('/admin/buku')->with('success', 'Buku berhasil dihapus!');
    }

    /* --- LAPORAN PEMINJAMAN --- */
    public function laporan()
    {
        $data = Peminjaman::join('buku', 'peminjaman.BukuID', '=', 'buku.BukuID')
            ->join('user', 'peminjaman.UserID', '=', 'user.UserID')
            ->join('kategori', 'buku.KategoriID', '=', 'kategori.KategoriID')
            ->select(
                'user.NamaLengkap',
                'buku.JudulBuku',
                'kategori.NamaKategori', 
                'peminjaman.TanggalPeminjaman', 
                'peminjaman.TanggalPengembalian',
                'peminjaman.StatusPeminjaman'
            )
            ->latest('peminjaman.TanggalPeminjaman')
            ->get();

        return view('admin.laporan', compact('data'));
    }

    /* --- MANAJEMEN PETUGAS (CRUD) --- */
    public function petugas()
    {
        $petugas = User::where('role', 'petugas')->latest()->get();
        return view('admin.tambahpetugas', compact('petugas'));
    }

    public function storePetugas(Request $request)
    {
        $request->validate([
            'Username'    => 'required|unique:user',
            'Password'    => 'required|min:6',
            'Email'       => 'required|email|unique:user',
            'NamaLengkap' => 'required',
        ]);

        User::create([
            'Username'    => $request->Username,
            'Password'    => Hash::make($request->Password),
            'Email'       => $request->Email,
            'NamaLengkap' => $request->NamaLengkap,
            'Alamat'      => $request->Alamat,
            'role'        => 'petugas'
        ]);

        return redirect('/admin/petugas')->with('success', 'Petugas baru berhasil didaftarkan!');
    }

    public function editPetugas($id)
    {
        $user = User::where('UserID', $id)->firstOrFail();
        return view('admin.edit_petugas', compact('user'));
    }

    public function updatePetugas(Request $request, $id)
    {
        $request->validate([
            'Username'    => 'required|unique:user,Username,'.$id.',UserID',
            'Email'       => 'required|email|unique:user,Email,'.$id.',UserID',
            'NamaLengkap' => 'required',
        ]);

        $user = User::where('UserID', $id)->firstOrFail();
        
        $data = [
            'Username'    => $request->Username,
            'Email'       => $request->Email,
            'NamaLengkap' => $request->NamaLengkap,
            'Alamat'      => $request->Alamat,
        ];

        if ($request->filled('Password')) {
            $data['Password'] = Hash::make($request->Password);
        }

        $user->update($data);

        return redirect('/admin/petugas')->with('success', 'Data petugas berhasil diperbarui!');
    }

    public function deletePetugas($id)
    {
        User::where('UserID', $id)->delete();
        return redirect('/admin/petugas')->with('success', 'Petugas berhasil dihapus!');
    }
}