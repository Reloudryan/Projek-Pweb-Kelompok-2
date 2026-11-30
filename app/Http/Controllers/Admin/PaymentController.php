<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\DailyQuota;

class PaymentController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'destination'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.payments.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load(['user', 'destination']);
        return view('admin.payments.show', compact('booking'));
    }

    public function verify(Booking $booking)
    {
        $booking->update(['status' => 'lunas']);

        return redirect()
            ->route('admin.payments.index')
            ->with('success', "Pembayaran {$booking->kode_booking} berhasil diverifikasi.");
    }

    public function reject(Booking $booking)
    {
        $quota = DailyQuota::where('destination_id', $booking->destination_id)
            ->where('tanggal', $booking->tanggal_kunjungan)
            ->first();

        if ($quota) {
            $quota->decrement('kuota_terpakai', $booking->jumlah_tiket);
        }

        $booking->update(['status' => 'batal']);

        return redirect()
            ->route('admin.payments.index')
            ->with('success', "Pembayaran {$booking->kode_booking} telah ditolak.");
    }
}