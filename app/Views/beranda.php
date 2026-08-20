<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HAYUTRIP.ID</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <div class="medsos">
        <div class="container">
            <ul>
                <li>
                    <a href="https://www.instagram.com/hayutrip.id"
                        target="_blank"
                        rel="noopener noreferrer"
                        title="Follow us on Instagram">
                        <i class="fa-brands fa-instagram"></i>
                    </a>
                </li>
                <li>
                    <a href="https://wa.me/628988056136"
                        target="_blank"
                        rel="noopener noreferrer"
                        title="Contact us on WhatsApp">
                        <i class="fa-brands fa-whatsapp"></i>
                    </a>
                </li>
                <li>
                    <a href="mailto:hayutrip.id@gmail.com"
                        target="_blank"
                        rel="noopener noreferrer"
                        title="Send Email">
                        <i class="fa-solid fa-envelope"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <header>
        <div class="container">
            <h1>
                <a href="index.html">
                    HAYUTRIP.ID
                </a>
            </h1>
                <ul>
                    <li class="active">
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
                <li>
                    <a href="<?= base_url('tentang') ?>">TENTANG</a>
                </li>
                </ul>
        </div>
    </header>
    <section class="destinasi">
        <h3>BERANDA</h3>
        <div class="scroll-container" id="ScrollContainer">
            <div class="foto">
                <img src="<?= base_url('asset/img/destinasiutama.jpg') ?>">
            </div>
            <div class="foto">
                <a href="destinasi.html">
                <img src="<?= base_url('asset/img/priceteerbaru.jpg') ?>">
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
</body>
</html>