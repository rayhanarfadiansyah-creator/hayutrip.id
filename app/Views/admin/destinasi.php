<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Destinasi</title>
    <link rel="stylesheet" href="<?= base_url('css/admin-destinasi.css') ?>">
    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="sidebar">
        <h2>HAYUTRIP</h2>
        <a href="<?= base_url('admin') ?>">
            <i class="fa-solid fa-house"></i>
            Dashboard
        </a>
        <a href="<?= base_url('admin/users') ?>">
            <i class="fa-solid fa-users"></i>
            Users
        </a>
        <a href="<?= base_url('admin/booking') ?>">
            <i class="fa-solid fa-ticket"></i>
            Booking
        </a>
        <a href="<?= base_url('admin/pembayaran') ?>">
            <i class="fa-solid fa-credit-card"></i>
            Pembayaran
        </a>
        <a href="<?= base_url('admin/paket') ?>">
            <i class="fa-solid fa-box"></i>
            Paket
        </a>
        <a href="<?= base_url('admin/destinasi') ?>" class="active">
            <i class="fa-solid fa-location-dot"></i>
            Destinasi
        </a>
        <a href="<?= base_url('logout') ?>">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </a>
    </div>
    <div class="container">
        <h2>Data Destinasi</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Destinasi</th>
                    <th>Lokasi</th>
                    <th>Deskripsi</th>
                    <th>Gambar</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach($destinasi as $d): ?>
                <tr>
                    <td><?= $d['id']; ?></td>
                    <td><?= $d['nama_destinasi']; ?></td>
                    <td><?= $d['lokasi']; ?></td>
                    <td><?= $d['deskripsi']; ?></td>
                    <td><?= $d['gambar']; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>