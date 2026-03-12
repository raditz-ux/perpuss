<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        return view('kategori.index', compact('kategoris'));
    }

    public function show($id)
    {
        $kategori = Kategori::with('bukus')->findOrFail($id);
        return view('kategori.show', compact('kategori'));
    }
}