<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PaketModel;

class Booking extends BaseController
{
    public function index()
    {
        return view('booking');
    }

    public function booking2()
    {
        return view('booking2');
    }

    public function simpan()
    {
        $bookingModel = new BookingModel();
        $paketModel   = new PaketModel();

        // Ambil data paket
        $paket = $paketModel->find($this->request->getPost('paket_id'));

        if (!$paket) {
            return redirect()->back()->with('error', 'Paket tidak ditemukan.');
        }

        // User yang sedang login
        $userId = session()->get('id');

        // Hitung total harga
        $jumlahPeserta = $this->request->getPost('jumlah_peserta');
        $totalHarga = $paket['harga'] * $jumlahPeserta;

        // Simpan booking
        $bookingModel->save([
            'kode_booking'   => 'HT' . date('YmdHis'),
            'user_id'        => $userId,
            'paket_id'       => $this->request->getPost('paket_id'),
            'tanggal'        => $this->request->getPost('tanggal'),
            'jumlah_peserta' => $jumlahPeserta,
            'catatan'        => $this->request->getPost('catatan'),
            'total_harga'    => $totalHarga,
            'status'         => 'Pending'
        ]);

        return redirect()->to('/booking2');
    }
}