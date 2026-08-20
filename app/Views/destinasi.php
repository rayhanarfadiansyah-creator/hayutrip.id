<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HAYUTRIP.ID - Destinasi</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/styledestinasi.css') ?>">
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
            <ul>
                <li>
                    <a href="<?= base_url('/') ?>">BERANDA</a>
                </li>
                <li class="active">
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
        <h3>DESTINASI WISATA</h3>
        <div class="slider-container">
            <div class="slider" id="slider">
                <div class="slide">
                    <a href="<?= base_url('labuanbajo') ?>">
                        <img src="<?= base_url('asset/img/destinasi1v2.jpg') ?>" alt="Labuan Bajo">
                    </a>
                </div>
                <div class="slide">
                    <a href="<?= base_url('rajaampat') ?>">
                        <img src="<?= base_url('asset/img/destinasi2v2.jpg') ?>" alt="Raja Ampat">
                    </a>
                </div>
                <div class="slide">
                    <a href="<?= base_url('kuta') ?>">
                        <img src="<?= base_url('asset/img/destinasi3v2.jpg') ?>" alt="Kuta Bali">
                    </a>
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