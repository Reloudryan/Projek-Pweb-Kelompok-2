@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Verifikasi Pembayaran</h2>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>Kode Booking</th>
                    <th>Pengunjung</th>
                    <th>Destinasi</th>
                    <th>Tanggal Kunjungan</th>
                    <th>Jumlah Tiket</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td><strong>{{ $booking->kode_booking }}</strong></td>
                    <td>{{ $booking->user->name }}</td>
                    <td>{{ $booking->destination->nama_destinasi }}</td>
                    <td>{{ \Carbon\Carbon::parse($booking->tanggal_kunjungan)->format('d M Y') }}</td>
                    <td>{{ $booking->jumlah_tiket }} tiket</td>
                    <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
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
                    <td>
                        <a href="{{ route('admin.payments.show', $booking) }}" 
                           class="btn btn-sm btn-info text-white">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">Belum ada data pembayaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $bookings->links() }}
        </div>
    </div>
</div>
@endsection