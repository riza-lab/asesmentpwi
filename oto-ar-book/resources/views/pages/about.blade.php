@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
    <h1>Tentang Kami</h1>
    <hr>
    <p>
        OtoAR Book dibuat sebagai project praktikum Pemrograman Web Interaktif 2 dengan Laravel 12.
        Aplikasi ini mengelola data buku AR otomotif beserta kategorinya (CRUD).
    </p>
    <table class="table table-bordered w-auto">
        <tr><th>Nama</th><td>{{ $nama }}</td></tr>
        <tr><th>Kelas</th><td>{{ $kelas }}</td></tr>
        <tr><th>NIM</th><td>{{ $nim }}</td></tr>
    </table>
@endsection
