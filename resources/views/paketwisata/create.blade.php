@extends('layouts.app')
@section('title', 'Tambah Paket Wisata - SIMATA')

@section('content')
    <h1>Tambah Paket Wisata</h1>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('paketwisata.store') }}" method="POST">
        @csrf
        <p><label>Nama Paket<br>
            <input type="text" name="nama_paket" value="{{ old('nama_paket') }}"></label></p>
        <p><label>Deskripsi<br>
            <textarea name="deskripsi">{{ old('deskripsi') }}</textarea></label></p>
        <p><label>Harga<br>
            <input type="number" name="harga" value="{{ old('harga') }}"></label></p>
        <p><label>Durasi (hari)<br>
            <input type="number" name="durasi" value="{{ old('durasi') }}"></label></p>

        <button type="submit">Simpan</button>
        <a href="{{ route('paketwisata.index') }}">Batal</a>
    </form>
@endsection