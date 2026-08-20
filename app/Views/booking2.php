<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Berhasil - HAYUTRIP.ID</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/booking2.css') ?>">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="medsos">
        <div class="container">
            <ul>
                <li>
                    <a href="https://www.instagram.com/hayutrip.id"
                        target="_blank">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </li>
                <li>
                    <a href="https://wa.me/628988056136"
                        target="_blank">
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
        </div>
    </header>
    <section class="confirmation">
        <div class="container">
            <i class="fa-solid fa-circle-check success-icon"></i>
            <h2>Booking Berhasil!</h2>
            <p>
                Terima kasih telah melakukan pemesanan di
                <strong>HAYUTRIP.ID</strong>.
            </p>
            <p>
                Booking Anda telah berhasil dibuat dan sedang menunggu proses pembayaran.
            </p>
            <p>
                Tim kami akan menghubungi Anda melalui WhatsApp atau Email apabila diperlukan.
            </p>
            <div class="button-group">
                <a href="<?= base_url('pembayaran') ?>" class="btn">
                    <i class="fa-solid fa-credit-card"></i>
                    Lanjutkan Pembayaran
                </a>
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
    <script src="<?= base_url('js/booking2.js') ?>"></script>
</body>
</html>