<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'booking_id',
        'metode',
        'bukti_transfer',
        'status'
    ];
}