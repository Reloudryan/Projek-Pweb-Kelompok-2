@extends('layouts.app')
@section('title', 'Paket Wisata - SIMATA')

@section('content')
    <h1>Daftar Paket Wisata</h1>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <a href="{{ route('paketwisata.create') }}">+ Tambah Paket</a>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Paket</th>
                <th>Harga</th>
                <th>Durasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($paketWisata as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nama_paket }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>{{ $item->durasi }} hari</td>
                    <td>
                        <a href="{{ route('paketwisata.edit', $item) }}">Edit</a>
                        <form action="{{ route('paketwisata.destroy', $item) }}" method="POST" style="display:inline"
                              onsubmit="return confirm('Hapus paket ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $paketWisata->links() }}
@endsection