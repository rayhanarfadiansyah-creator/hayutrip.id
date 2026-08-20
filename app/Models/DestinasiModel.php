<?php

namespace App\Models;

use CodeIgniter\Model;

class DestinasiModel extends Model
{
    protected $table = 'destinasi';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama_destinasi',
        'lokasi',
        'deskripsi',
        'gambar'
    ];
}