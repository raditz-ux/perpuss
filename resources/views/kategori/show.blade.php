@extends('layouts.app')

@section('content')
<h1>Buku di Kategori: {{ $kategori->nama_kategori }}</h1>

@if($kategori->bukus->count() > 0)
    <ul>
        @foreach($kategori->bukus as $buku)
            <li>
                <h3>{{ $buku->judul }}</h3>
                <p>Penulis: {{ $buku->penulis }}</p>
                <p>{{ $buku->deskripsi }}</p>
                @if($buku->foto)
                    <img src="{{ asset('storage/' . $buku->foto) }}" width="150" alt="{{ $buku->judul }}">
                @endif
            </li>
        @endforeach
    </ul>
@else
    <p>Belum ada buku di kategori ini.</p>
@endif
@endsection