<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - HAYUTRIP.ID</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/pembayaran.css') ?>">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="medsos">
    <div class="container">
        <ul>
            <li>
                <a href="https://www.instagram.com/hayutrip.id" target="_blank">
                    <i class="fa-brands fa-instagram"></i>
                </a>
            </li>
            <li>
                <a href="https://wa.me/628988056136" target="_blank">
                    <i class="fa-brands fa-whatsapp"></i>
                </a>
            </li>
            <li>
                <a href="mailto:hayutrip.id@gmail.com">
                    <i class="fa-solid fa-envelope"></i>
                </a>
            </li>
        </ul>
    </div>
</div>
<header>
    <div class="container">
        <h1>
            <a href="<?= base_url('/') ?>">
                HAYUTRIP.ID
            </a>
        </h1>
        <ul>
            <li>
                <a href="<?= base_url('/') ?>">BERANDA</a>
            </li>
            <li>
                <a href="<?= base_url('destinasi') ?>">DESTINASI</a>
            </li>
            <li>
                <a href="<?= base_url('paket') ?>">PAKET</a>
            </li>
            <li>
                <a href="<?= base_url('booking') ?>">BOOKING</a>
            </li>
            <li class="active">
                <a href="<?= base_url('pembayaran') ?>">PEMBAYARAN</a>
            </li>
            <li>
                <a href="<?= base_url('tentang') ?>">TENTANG</a>
            </li>
        </ul>
    </div>
</header>
<section class="payment">
    <h2>PEMBAYARAN</h2>
    <div class="payment-container">
        <div class="left">
            <h3>Metode Pembayaran</h3>
            <div class="bank">
                <i class="fa-solid fa-building-columns"></i>
                <div>
                    <h4>Bank BCA</h4>
                    <p>1234567890</p>
                    <small>a.n. HAYUTRIP.ID</small>
                </div>
            </div>
            <div class="bank">
                <i class="fa-solid fa-building-columns"></i>
                <div>
                    <h4>Bank Mandiri</h4>
                    <p>9876543210</p>
                    <small>a.n. HAYUTRIP.ID</small>
                </div>
            </div>
            <form action="<?= base_url('pembayaran/upload') ?>" method="post" enctype="multipart/form-data">
                <input type="hidden"
                    name="booking_id"
                    value="<?= $booking['id']; ?>">
                <input type="hidden"
                    name="metode"
                    value="Transfer Bank">
                <h3>Upload Bukti Transfer</h3>
                <input
                    type="file"
                    name="bukti_transfer"
                    required>
                <button
                    type="submit"
                    class="pay-btn">
                    Konfirmasi Pembayaran
                </button>
            </form>
        </div>
        <div class="right">
            <h3>Ringkasan Pesanan</h3>
            <table>
                <tr>
                    <td>Nama</td>
                    <td>: <?= esc($booking['nama']) ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>: <?= esc($booking['email']) ?></td>
                </tr>
                <tr>
                    <td>WhatsApp</td>
                    <td>: <?= esc($booking['no_hp']) ?></td>
                </tr>
                <tr>
                    <td>Destinasi</td>
                    <td>: <?= esc($booking['nama_destinasi']) ?></td>
                </tr>
                <tr>
                    <td>Paket</td>
                    <td>: <?= esc($booking['nama_paket']) ?></td>
                </tr>
                <tr>
                    <td>Peserta</td>
                    <td>: <?= esc($booking['jumlah_peserta']) ?></td>
                </tr>
                <tr>
                    <td>Tanggal</td>
                    <td>: <?= esc($booking['tanggal']) ?></td>
                </tr>
            </table>
            <div class="total">
                <p>Total Pembayaran</p>
                <h1>
                    Rp <?= number_format($booking['total_harga'],0,',','.'); ?>
                </h1>
            </div>
        </div>
    </div>
</section>
<footer>
    <div class="container">
        <small>
            Copyright &copy; 2025 - Kelompok 9.
            All Rights Reserved.
        </small>
    </div>
</footer>
</body>
</html>