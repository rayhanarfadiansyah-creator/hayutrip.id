<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet"
href="<?= base_url('css/admin.css') ?>">
</head>
<body>
    <div class="sidebar">
        <h2>HAYUTRIP</h2>
            <a href="<?= base_url('admin') ?>">
                <i class="fa fa-home"></i>
                    Dashboard
            </a>
            <a href="<?= base_url('admin/users') ?>">
                <i class="fa fa-users"></i>
                    Users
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
    <div class="content">
        <h1>Dashboard Admin</h1>
            <div class="cards">
            <div class="card">
                <h2><?= $user ?></h2>
                    <p>User</p>
            </div>
            <div class="card">
                <h2><?= $booking ?></h2>
                    <p>Booking</p>
            </div>
            <div class="card">
                <h2><?= $pembayaran ?></h2>
                    <p>Pembayaran</p>
            </div>
            <div class="card">
                <h2><?= $paket ?></h2>
                    <p>Paket</p>
            </div>
            <div class="card">
                <h2><?= $destinasi ?></h2>
                    <p>Destinasi</p>
            </div>
    </div>
</div>
</body>
</html>