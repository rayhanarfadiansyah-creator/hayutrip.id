<?php

namespace App\Controllers;

class Pembayaran extends BaseController
{
    public function konfirmasi()
{
    $bookingModel = new \App\Models\BookingModel();

    $booking = $bookingModel
        ->select('
            booking.*,
            users.nama,
            users.email,
            users.no_hp,
            paket.nama_paket,
            destinasi.nama_destinasi
        ')
        ->join('users', 'users.id = booking.user_id')
        ->join('paket', 'paket.id = booking.paket_id')
        ->join('destinasi', 'destinasi.id = paket.destinasi_id')
        ->where('booking.user_id', session()->get('id'))
        ->orderBy('booking.id', 'DESC')
        ->first();

    return view('konfirmasi', [
        'booking' => $booking
    ]);
}
}