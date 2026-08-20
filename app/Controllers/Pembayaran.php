<?php

namespace App\Controllers;

use App\Models\BookingModel;

class Pembayaran extends BaseController
{
    private function getBooking()
    {
        $bookingModel = new BookingModel();

        return $bookingModel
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
    }

    public function index()
    {
        return view('pembayaran', [
            'booking' => $this->getBooking()
        ]);
    }

    public function konfirmasi()
    {
        return view('konfirmasi', [
            'booking' => $this->getBooking()
        ]);
    }

    public function upload()
    {
        return redirect()->to('/konfirmasi');
    }
}