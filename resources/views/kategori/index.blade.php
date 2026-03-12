@extends('layouts.app')

@section('content')
<h1>Daftar Kategori Buku</h1>
<ul>
    @foreach($kategoris as $kategori)
        <li>
            <a href="{{ route('kategori.show', $kategori->id) }}">
                {{ $kategori->nama_kategori }}
            </a>
        </li>
    @endforeach
</ul>
@endsection