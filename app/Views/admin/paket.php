<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Paket</title>
<link rel="stylesheet"
href="<?= base_url('css/admin-paket.css') ?>">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <header>
        <h2>HAYUTRIP</h2>
        <div>
            <a href="<?= base_url('admin') ?>">
                <i class="fa fa-home"></i>
                    Dashboard
            </a>
            <a href="<?= base_url('admin/users') ?>">
                <i class="fa fa-users"></i>
                    User
            </a>
            <a href="<?= base_url('admin/booking') ?>">
                <i class="fa fa-ticket"></i>
                    Booking
            </a>
            <a href="<?= base_url('admin/pembayaran') ?>">
                <i class="fa fa-credit-card"></i>
                    Pembayaran
            </a>
            <a href="<?= base_url('admin/paket') ?>">
                <i class="fa fa-box"></i>
                    Paket
            </a>
            <a href="<?= base_url('admin/destinasi') ?>">
                <i class="fa fa-location-dot"></i>
                    Destinasi
            </a>
            <a href="<?= base_url('logout') ?>">
                <i class="fa fa-right-from-bracket"></i>
                    Logout
            </a>
        </div>
    </header>
    <div class="container">
        <h2>Data Paket</h2>
            <a href="#" class="btn-add">
                <i class="fa-solid fa-plus"></i>
                    Tambah Paket
            </a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Destinasi</th>
                    <th>Nama Paket</th>
                    <th>Harga</th>
                    <th>Fasilitas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($paket as $p): ?>
                    <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= $p['nama_destinasi'] ?></td>
                            <td><?= $p['nama_paket'] ?></td>
                            <td>Rp <?= number_format($p['harga'],0,',','.') ?></td>
                            <td><?= $p['fasilitas'] ?></td>
                        <td>
                            <a href="#" class="btn-edit">
                                <i class="fa-solid fa-pen"></i>
                                    Edit
                            </a>
                            <a href="#" class="btn-delete">
                                <i class="fa-solid fa-trash"></i>
                                    Hapus
                            </a>
                        </td>
                    </tr>
                        <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>