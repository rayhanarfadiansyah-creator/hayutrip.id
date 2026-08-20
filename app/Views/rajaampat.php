<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HAYUTRIP.ID</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="medsos">
        <div class="container">
            <ul>
                <li><a href="https://www.instagram.com/hayutrip.id" target="_blank" rel="noopener noreferrer" title="Follow us on Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                <li><a href="https://wa.me/628988056136" target="_blank" rel="noopener noreferrer" title="Contact us on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a></li>
                <li><a href="https://mail.google.com/mail/?view=cm&fs=1&to=hayutrip.id@gmail.com&su=Pertanyaan%20dari%20Website&body=Halo%20HAYUTRIP.ID,%20saya%20ingin%20bertanya%20tentang..." target="_blank" rel="noopener noreferrer" title="Send us an email via Gmail"><i class="fa-solid fa-envelope" style="color: #ffffff;"></i></a></li>
            </ul>
        </div>
    </div>
    <header>
        <div class="container">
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
                <h3>
                    Raja Ampat
                </h3>
            <div class="Scroll-container"
                id="ScrollContainer">
                <div class="foto">
                    <a href="https://id.trip.com/things-to-do/list?pagetype=city&citytype=dt&id=1454199&name=Kabupaten%20Raja%20Ampat&locale=id-ID&curr=USD">
                        <img src="<?= base_url('asset/img/destinasirajav3.JPG') ?>" alt="Teluk Kabui">
                    </a>
                    <a href="https://id.trip.com/travel-guide/attraction/raja-ampat/piaynemo-raja-ampat-136949810?curr=USD&locale=id-ID">
                        <img src="<?= base_url('asset/img/destinasiRAv3.JPG') ?>" alt="Pulau Piaynemo">
                    </a>
                    <a href="https://id.trip.com/travel-guide/attraction/arborek/arborek-village-56064213?curr=USD&locale=id-ID">
                        <img src="<?= base_url('asset/img/destinasiRA3v3.JPG') ?>" alt="Desa Arborek">
                    </a>
                </div>
    </header>
        <footer>
            <div class="container">
                <small>Copyright &copy; 2025 - Kelompok 9. All Rights Reserved.</small>
            </div>
        </footer>
</body>
</html>