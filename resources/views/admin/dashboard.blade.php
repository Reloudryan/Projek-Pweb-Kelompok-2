@extends('layouts.app')

@section('title', 'Dashboard Admin - SIMATA')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold mb-1">Dashboard Admin SIMATA</h3>
    <p class="text-muted">Selamat datang, Admin SIMATA. Silakan pilih menu pengelolaan di bawah ini.</p>
</div>

<div class="row g-4">
    <!-- Kartu 1: Total Pengguna (Aktif) -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 bg-white">
            <div class="card-body">
                <h6 class="text-muted text-uppercase">Total Pengguna</h6>
                <h2 class="fw-bold text-primary my-2">{{ $totalUsers ?? 0 }}</h2>
                <p class="small text-muted mb-3">Kelola akun admin dan pengunjung terdaftar.</p>
                <a href="{{ route('admin.users.index') }}" class="btn btn-primary btn-sm">
                    Kelola Pengguna →
                </a>
            </div>
        </div>
    </div>

    <!-- Kartu 2: Paket & Destinasi Wisata (Menunggu Integrasi) -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 bg-white">
            <div class="card-body">
                <h6 class="text-muted text-uppercase">Paket & Destinasi Wisata</h6>
                <h2 class="fw-bold text-secondary my-2">-</h2>
                <p class="small text-muted mb-3">Modul pengelolaan destinasi & paket wisata (Anggota 2).</p>
                <button class="btn btn-outline-secondary btn-sm" disabled>
                    Menunggu Integrasi
                </button>
            </div>
        </div>
    </div>

    <!-- Kartu 3: Transaksi Tiket (Menunggu Integrasi) -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 bg-white">
            <div class="card-body">
                <h6 class="text-muted text-uppercase">Transaksi Tiket</h6>
                <h2 class="fw-bold text-secondary my-2">-</h2>
                <p class="small text-muted mb-3">Modul pemesanan & laporan tiket (Anggota 3 & 4).</p>
                <button class="btn btn-outline-secondary btn-sm" disabled>
                    Menunggu Integrasi
                </button>
            </div>
        </div>
    </div>

    <!-- Kartu 4: Kuota Harian (Aktif - Modul Ulfatun) -->
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 bg-white">
            <div class="card-body">
                <h6 class="text-muted text-uppercase">Kuota Harian</h6>
                <h2 class="fw-bold text-primary my-2">Aktif</h2>
                <p class="small text-muted mb-3">Atur batas kuota kunjungan harian destinasi wisata.</p>
                <a href="{{ route('admin.daily-quotas.index') }}" class="btn btn-primary btn-sm">
                    Kelola Kuota Harian →
                </a>
            </div>
        </div>
    </div>
</div>
@endsection