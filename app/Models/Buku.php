<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'buku';

    // Primary key tabel
    protected $primaryKey = 'BukuID';

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'KategoriID',
        'JudulBuku',
        'Penulis',
        'Penerbit',
        'TahunTerbit'
    ];

    /**
     * Relasi ke model Kategori
     * Menghubungkan KategoriID di tabel buku dengan tabel kategori
     */
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'KategoriID');
    }

    /**
     * Relasi Tambahan (Opsional)
     * Jika Anda ingin melihat siapa saja yang mengulas buku ini
     */
    public function ulasan()
    {
        return $this->hasMany(UlasanBuku::class, 'BukuID');
    }
}