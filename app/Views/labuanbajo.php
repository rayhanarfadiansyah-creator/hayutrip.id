<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Labuan Bajo - HAYUTRIP.ID</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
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
        <h3>LABUAN BAJO</h3>
        <div class="Scroll-container" id="ScrollContainer">
            <div class="foto">
                <a href="https://id.trip.com/travel-guide/attraction/komodo/komodo-island-18699982?curr=USD&locale=id-ID" target="_blank">
                    <img src="<?= base_url('asset/img/destinasibajo1v3.JPG') ?>" alt="Pulau Komodo">
                </a>
                <a href="https://id.trip.com/travel-guide/attraction/sekaroh/pink-beach-23031624?curr=USD&locale=id-ID" target="_blank">
                    <img src="<?= base_url('asset/img/destinasi2v3.JPG') ?>" alt="Pink Beach">
                </a>
                <a href="https://id.trip.com/travel-guide/attraction/tanjung-boleng/start-boat-to-goa-rangko-146404619?curr=USD&locale=id-ID" target="_blank">
                    <img src="<?= base_url('asset/img/desitinasi3v3.JPG') ?>" alt="Goa Rangko">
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