<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    /**
     * 1. Menampilkan semua buku beserta kategorinya
     */
    public function index() {
        $data = DB::table('buku')
            ->leftJoin('kategori', 'buku.KategoriID', '=', 'kategori.KategoriID')
            ->select('buku.*', 'kategori.NamaKategori')
            ->get();

        return view('petugas.buku.index', compact('data')); 
    }

    /**
     * 2. Menuju halaman form tambah
     */
    public function create() {
        $kategori = DB::table('kategori')->get();
        return view('petugas.buku.tambah', compact('kategori'));
    }

    /**
     * 3. Menyimpan Buku Baru (Store)
     */
    public function store(Request $request) {
        DB::table('buku')->insert([
            'JudulBuku'   => $request->JudulBuku,
            'Penulis'     => $request->Penulis,
            'Penerbit'    => $request->Penerbit,
            'TahunTerbit' => $request->TahunTerbit,
            'KategoriID'  => $request->KategoriID, 
        ]);

        return redirect('/petugas/buku')->with('success', 'Buku berhasil ditambah!');
    }

    /**
     * 4. Menuju halaman form edit
     */
    public function edit($id) {
        $buku = DB::table('buku')->where('BukuID', $id)->first();
        $kategori = DB::table('kategori')->get();
        return view('petugas.buku.edit', compact('buku', 'kategori'));
    }

    /**
     * 5. Memperbarui Data Buku (Update)
     */
    public function update(Request $request, $id) {
        DB::table('buku')->where('BukuID', $id)->update([
            'JudulBuku'   => $request->JudulBuku,
            'Penulis'     => $request->Penulis,
            'Penerbit'    => $request->Penerbit,
            'TahunTerbit' => $request->TahunTerbit,
            'KategoriID'  => $request->KategoriID,
        ]);

        return redirect('/petugas/buku')->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * 6. Menghapus buku (Destroy)
     */
    public function destroy($id) {
        DB::table('buku')->where('BukuID', $id)->delete();
        
        return redirect()->back()->with('success', 'Buku berhasil dihapus!');
    }
}