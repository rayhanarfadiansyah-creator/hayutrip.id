<!DOCTYPE html>
<html>
<head>
    <title>Admin Pembayaran</title>
        <link rel="stylesheet"
            href="<?= base_url('css/admin-pembayaran.css')?>">
        <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <header>
        <h2>HAYUTRIP</h2>
            <div>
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
                <a href="<?= base_url('admin/pembayaran') ?>" class="active">
                    <i class="fa-solid fa-credit-card"></i>
                    Pembayaran
                </a>
                <a href="<?= base_url('admin/paket') ?>">
                    <i class="fa-solid fa-box"></i>
                    Paket
                </a>
                <a href="<?= base_url('admin/destinasi') ?>">
                    <i class="fa-solid fa-location-dot"></i>
                    Destinasi
                </a>
                <a href="<?= base_url('logout') ?>">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </a>
                </div>
    </header>
        <div class="container">
            <h2>Data Pembayaran</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Kode Booking</th>
                            <th>Nama</th>
                            <th>Metode</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                <tbody>
                    <?php foreach($pembayaran as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= $p['kode_booking'] ?></td>
                        <td><?= $p['nama'] ?></td>
                        <td><?= $p['metode'] ?></td>
                        <td>
                            <a href="<?= base_url('uploads/'.$p['bukti_transfer']) ?>" target="_blank">
                                Lihat Bukti
                            </a>
                        </td>
                        <td><?= $p['status'] ?></td>
                            <td>
                                <a href="<?= base_url('admin/pembayaran/approve/'.$p['id']) ?>" class="btn-edit">
                                    Approve
                            </a>
                            <a href="<?= base_url('admin/pembayaran/tolak/'.$p['id']) ?>" class="btn-delete">
                                Tolak
                            </a>
                        </td>
                    </tr>
                        <?php endforeach; ?>
                </tbody>
                </table>
            </div>
</body>
</html>