<!DOCTYPE html>
<html>
<head>
<title>Edit Booking</title>
<link rel="stylesheet" href="<?= base_url('css/admin-booking.css') ?>">
</head>
<body>
    <div class="container">
        <h2>Edit Booking</h2>
        <form action="<?= base_url('admin/booking/update/'.$booking['id']) ?>" method="post">
            <label>Tanggal</label>
                    <input type="date"
                        name="tanggal"
                        value="<?= $booking['tanggal'] ?>">
                        <br><br>
                        <label>Jumlah Peserta</label>
                            <input type="number"
                                        name="jumlah_peserta"
                                        value="<?= $booking['jumlah_peserta'] ?>">
                                        <br><br>
                                        <label>Status</label>
                                        <select name="status">
                                            <option value="Pending"
                                                <?= $booking['status']=='Pending'?'selected':'' ?>>
                                                Pending
                                            </option>
                                            <option value="Lunas"
                                                <?= $booking['status']=='Lunas'?'selected':'' ?>>
                                                Lunas
                                            </option>
            <option value="Selesai"
            <?= $booking['status']=='Selesai'?'selected':'' ?>>
            Selesai
            </option>
            </select>
            <br><br>
            <button class="btn-add">
            Simpan
            </button>
        </form>
    </div>
</body>
</html>