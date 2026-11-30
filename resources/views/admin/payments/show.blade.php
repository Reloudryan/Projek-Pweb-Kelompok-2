@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Detail Pembayaran</h2>
    <a href="{{ route('admin.payments.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white fw-bold">
                Informasi Pemesanan
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td width="40%"><strong>Kode Booking</strong></td>
                        <td>{{ $booking->kode_booking }}</td>
                    </tr>
                    <tr>
                        <td><strong>Pengunjung</strong></td>
                        <td>{{ $booking->user->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Email</strong></td>
                        <td>{{ $booking->user->email }}</td>
                    </tr>
                    <tr>
                        <td><strong>Destinasi</strong></td>
                        <td>{{ $booking->destination->nama_destinasi }}</td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Kunjungan</strong></td>
                        <td>{{ \Carbon\Carbon::parse($booking->tanggal_kunjungan)->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jumlah Tiket</strong></td>
                        <td>{{ $booking->jumlah_tiket }} tiket</td>
                    </tr>
                    <tr>
                        <td><strong>Total Harga</strong></td>
                        <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Status</strong></td>
                        <td>
                            @if($booking->status === 'menunggu_pembayaran')
                                <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                            @elseif($booking->status === 'lunas')
                                <span class="badge bg-success">Lunas</span>
                            @elseif($booking->status === 'selesai')
                                <span class="badge bg-primary">Selesai</span>
                            @else
                                <span class="badge bg-danger">Batal</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white fw-bold">
                Bukti Pembayaran
            </div>
            <div class="card-body text-center">
                @if($booking->bukti_bayar)
                    <img src="{{ asset('storage/' . $booking->bukti_bayar) }}" 
                         alt="Bukti Pembayaran" 
                         class="img-fluid rounded mb-3"
                         style="max-height: 400px;">
                @else
                    <div class="text-muted py-5">
                        <p>Belum ada bukti pembayaran yang diunggah.</p>
                    </div>
                @endif
            </div>
        </div>

        @if($booking->status === 'menunggu_pembayaran')
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark fw-bold">
                Tindakan Verifikasi
            </div>
            <div class="card-body d-flex gap-2">
                <form action="{{ route('admin.payments.verify', $booking) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success"
                        onclick="return confirm('Verifikasi pembayaran ini?')">
                        ✓ Verifikasi (Lunas)
                    </button>
                </form>
                <form action="{{ route('admin.payments.reject', $booking) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-danger"
                        onclick="return confirm('Tolak pembayaran ini? Kuota akan dikembalikan.')">
                        ✗ Tolak Pembayaran
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection