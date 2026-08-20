<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran - HAYUTRIP.ID</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/konfirmasi.css') ?>">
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
                    <a href="<?= base_url('konfirmasi') ?>">KONFIRMASI</a>
                </li>
                <li>
                    <a href="<?= base_url('tentang') ?>">TENTANG</a>
                </li>
            </ul>
        </div>
    </header>
    <section class="confirmation">
        <div class="confirmation-card">
            <i class="fa-solid fa-circle-check success-icon"></i>
            <h2>Pembayaran Berhasil Dikirim!</h2>
            <p>
                Terima kasih telah melakukan pembayaran di
                <strong>HAYUTRIP.ID</strong>.
            </p>
            <p>
                Bukti transfer Anda telah berhasil diupload dan sedang menunggu proses verifikasi oleh admin.
            </p>
            <div class="info">
    <div>
        <strong>ID Booking</strong>
        <span id="booking_id">
            <?= esc($booking['kode_booking']) ?>
        </span>
    </div>
    <div>
        <strong>Nama Pemesan</strong>
        <span id="nama">
            <?= esc($booking['nama']) ?>
        </span>
    </div>
    <div>
        <strong>Destinasi</strong>
        <span id="destinasi">
            <?= esc($booking['nama_destinasi']) ?>
        </span>
    </div>
    <div>
        <strong>Paket</strong>
        <span id="paket">
            <?= esc($booking['nama_paket']) ?>
        </span>
    </div>
    <div>
        <strong>Status</strong>
        <span class="status">
            <?= esc($booking['status']) ?>
        </span>
    </div>
    <div>
        <strong>Total Pembayaran</strong>
        <span id="total">
            Rp <?= number_format($booking['total_harga'], 0, ',', '.') ?>
        </span>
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