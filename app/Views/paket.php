<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PAKET - HAYUTRIP.ID</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/stylepaket.css') ?>">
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
                <li class="active">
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
        <h3>PRICE PACKAGE</h3>
        <div class="slider-container">
            <div class="slider" id="slider">
                <div class="slide">
                    <img src="<?= base_url('asset/img/paket (2).jpeg') ?>" alt="Labuan Bajo">
                </div>
                <div class="slide">
                    <img src="<?= base_url('asset/img/paket (1).jpeg') ?>" alt="Raja Ampat">
                </div>
                <div class="slide">
                    <img src="<?= base_url('asset/img/kutapricev2.jpg') ?>" alt="Kuta Bali">
                </div>
            </div>
            <button class="nav-btn prev" id="prevBtn">
                &#10094;
            </button>
            <button class="nav-btn next" id="nextBtn">
                &#10095;
            </button>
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
    <script src="<?= base_url('js/destinasi.js') ?>"></script>
</body>
</html>