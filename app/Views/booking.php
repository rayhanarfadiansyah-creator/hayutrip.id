<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking - HAYUTRIP.ID</title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/stylebooking.css') ?>">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <div class="medsos">
        <div class="container">
            <ul>
                <li><a href="https://instagram.com/hayutrip.id"><i class="fa-brands fa-instagram"></i></a></li>
                <li><a href="https://wa.me/628988056136"><i class="fa-brands fa-whatsapp"></i></a></li>
                <li><a href="mailto:hayutrip.id@gmail.com"><i class="fa-solid fa-envelope"></i></a></li>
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
                <li class="active">
                    <a href="<?= base_url('booking') ?>">BOOKING</a>
                </li>
                <li>
                    <a href="<?= base_url('tentang') ?>">TENTANG</a>
                </li>
            </ul>
        </div>
    </header>
    <section class="booking">
        <h2>BOOKING TRIP</h2>
        <div class="booking-card">
            <form action="<?= base_url('booking/simpan') ?>" method="post">
                <div class="input-group">
                    <label>Paket</label>
                        <select name="paket_id" required>
                            <option value="">-- Pilih Paket --</option>
                            <option value="1">Labuan Bajo - Kelas Menengah</option>
                            <option value="2">Labuan Bajo - Kelas Atas</option>
                            <option value="3">Raja Ampat - Kelas Menengah</option>
                            <option value="4">Raja Ampat - Kelas Atas</option>
                            <option value="5">Kuta Bali - Kelas Menengah</option>
                            <option value="6">Kuta Bali - Kelas Atas</option>
                        </select>
                </div>
                <div class="input-group">
                    <label>Tanggal Keberangkatan</label>
                    <input type="date"
                        name="tanggal"
                        required>
                </div>
                <div class="input-group">
                    <label>Jumlah Peserta</label>
                    <input type="number"
                            name="jumlah_peserta"
                            min="1"
                            value="1"
                            required>
                </div>
                <div class="input-group">
                    <label>Catatan Tambahan</label>
                    <textarea
                        name="catatan"
                        rows="5"
                        placeholder="Contoh: ingin kamar twin, request makanan halal, dll"></textarea>
                </div>
                <button type="submit" class="btn-book">
                    BOOK SEKARANG
                </button>
            </form>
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