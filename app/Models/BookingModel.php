<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'booking';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'kode_booking',
        'user_id',
        'paket_id',
        'tanggal',
        'jumlah_peserta',
        'catatan',
        'total_harga',
        'status'
    ];
}