<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\BookingModel;
use App\Models\PembayaranModel;
use App\Models\PaketModel;
use App\Models\DestinasiModel;

class Admin extends BaseController
{
    public function dashboard()
    {
        $user = new UserModel();
        $booking = new BookingModel();
        $pembayaran = new PembayaranModel();
        $paket = new PaketModel();
        $destinasi = new DestinasiModel();

        return view('admin/dashboard', [
            'user'        => $user->countAll(),
            'booking'     => $booking->countAll(),
            'pembayaran'  => $pembayaran->countAll(),
            'paket'       => $paket->countAll(),
            'destinasi'   => $destinasi->countAll()
        ]);
    }

    
    public function users()
    {
        $userModel = new UserModel();

        return view('admin/users', [
            'users' => $userModel->findAll()
        ]);
    }

    public function booking()
    {
        $bookingModel = new BookingModel();

        $data['booking'] = $bookingModel
            ->select('
                booking.*,
                users.nama,
                paket.nama_paket,
                destinasi.nama_destinasi
            ')
            ->join('users', 'users.id = booking.user_id')
            ->join('paket', 'paket.id = booking.paket_id')
            ->join('destinasi', 'destinasi.id = paket.destinasi_id')
            ->orderBy('booking.id', 'DESC')
            ->findAll();

        return view('admin/booking', $data);
    }

    public function editBooking($id)
    {
        $bookingModel = new BookingModel();

        $data['booking'] = $bookingModel->find($id);

        return view('admin/edit_booking', $data);
    }

    public function updateBooking($id)
    {
        $bookingModel = new BookingModel();

        $bookingModel->update($id, [
            'tanggal'          => $this->request->getPost('tanggal'),
            'jumlah_peserta'   => $this->request->getPost('jumlah_peserta'),
            'status'           => $this->request->getPost('status')
        ]);

        return redirect()->to('/admin/booking');
    }

    public function deleteBooking($id)
    {
        $bookingModel = new BookingModel();

        $bookingModel->delete($id);

        return redirect()->to('/admin/booking');
    }

    public function pembayaran()
    {
    $pembayaranModel = new PembayaranModel();

    $data['pembayaran'] = $pembayaranModel
        ->select('
            pembayaran.*,
            booking.kode_booking,
            users.nama
        ')
        ->join('booking','booking.id=pembayaran.booking_id')
        ->join('users','users.id=booking.user_id')
        ->findAll();

    return view('admin/pembayaran',$data);
}
public function approvePembayaran($id)
{
    $pembayaran = new PembayaranModel();

    $data = $pembayaran->find($id);

    $pembayaran->update($id,[
        'status'=>'Diterima'
    ]);

    $booking = new BookingModel();

    $booking->update($data['booking_id'],[
        'status'=>'Lunas'
    ]);

    return redirect()->to('/admin/pembayaran');
}
public function tolakPembayaran($id)
{
    $pembayaran = new PembayaranModel();

    $pembayaran->update($id,[
        'status'=>'Ditolak'
    ]);

    return redirect()->to('/admin/pembayaran');
}

    
    public function paket()
    {
        $paketModel = new PaketModel();

        $data['paket'] = $paketModel
            ->select('
                paket.*,
                destinasi.nama_destinasi
            ')
            ->join('destinasi', 'destinasi.id = paket.destinasi_id')
            ->findAll();

        return view('admin/paket', $data);
    }

    
    public function destinasi()
    {
        $destinasiModel = new DestinasiModel();

        $data['destinasi'] = $destinasiModel->findAll();

        return view('admin/destinasi', $data);
    }
}