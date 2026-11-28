@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <h1>OtoAR Book</h1>
    <hr>
    <p class="lead">Buku AR Otomotif Interaktif</p>
    <p>
        OtoAR Book adalah katalog buku Augmented Reality (AR) bertema otomotif. Pindai halaman buku dengan
        kamera ponsel untuk melihat model 3D mesin, sistem rem, kelistrikan, dan komponen kendaraan lainnya.
    </p>
    <a href="/product" class="btn btn-primary">Lihat Buku AR</a>
    <a href="/category" class="btn btn-outline-primary">Kategori Buku AR</a>
@endsection
