<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Booking</title>
<link rel="stylesheet" href="<?= base_url('css/admin-booking.css') ?>">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <header>
        <h2>HAYUTRIP</h2>
            <div>
            <a href="<?= base_url('admin') ?>"><i class="fa fa-home"></i> Dashboard</a>
            <a href="<?= base_url('admin/users') ?>"><i class="fa fa-users"></i> Users</a>
            <a href="<?= base_url('admin/booking') ?>"><i class="fa fa-ticket"></i> Booking</a>
            <a href="<?= base_url('admin/pembayaran') ?>"><i class="fa fa-credit-card"></i> Pembayaran</a>
            <a href="<?= base_url('admin/paket') ?>"><i class="fa fa-box"></i> Paket</a>
            <a href="<?= base_url('admin/destinasi') ?>"><i class="fa fa-location-dot"></i> Destinasi</a>
            <a href="<?= base_url('logout') ?>"><i class="fa fa-right-from-bracket"></i> Logout</a>
            </div>
    </header>
    <div class="container">
        <h2>Data Booking</h2>
        <table>
            <thead>
                <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Destinasi</th>
                <th>Paket</th>
                <th>Peserta</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
                </tr>
            </thead>
            <body>
                <?php foreach($booking as $b): ?>
                    <tr>
                        <td><?= $b['kode_booking'] ?></td>
                        <td><?= $b['nama'] ?></td>
                        <td><?= $b['nama_destinasi'] ?></td>
                        <td><?= $b['nama_paket'] ?></td>
                        <td><?= $b['jumlah_peserta'] ?></td>
                        <td>Rp <?= number_format($b['total_harga'],0,',','.') ?></td>
                        <td><?= $b['status'] ?></td>
                        <td>
                            <a href="#" class="btn-edit">
                            Detail
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </body>
        </table>
    </div>
</body>
</html>