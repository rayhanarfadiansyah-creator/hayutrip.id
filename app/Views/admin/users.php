<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Data User</title>
    <link rel="stylesheet"
        href="<?= base_url('css/admin.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/admin-user.css') ?>">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
    <header>
        <h2>HAYUTRIP</h2>
        <div>
            <a href="<?= base_url('admin') ?>">
                <i class="fa fa-home"></i>
                    <span>Dashboard</span>
            </a>
            <a href="<?= base_url('admin/users') ?>">
                <i class="fa fa-users"></i>
                    <span>Users</span>
            </a>
            <a href="<?= base_url('admin/booking') ?>">
                <i class="fa fa-ticket"></i>
                    <span>Booking</span>
            </a>
            <a href="<?= base_url('admin/pembayaran') ?>">
                <i class="fa fa-credit-card"></i>
                    <span>Pembayaran</span>
            </a>
            <a href="<?= base_url('admin/paket') ?>">
                <i class="fa fa-box"></i>
                    <span>Paket</span>
            </a>
            <a href="<?= base_url('admin/destinasi') ?>">
                <i class="fa fa-location-dot"></i>
                    <span>Destinasi</span>
            </a>
            <a href="<?= base_url('logout') ?>">
                <i class="fa fa-right-from-bracket"></i>
                    <span>Logout</span>
            </a>
        </div>
    </header>
    <div class="container">
    <h2>Data User</h2>
        <a href="#" class="btn-add">
            <i class="fa-solid fa-user-plus"></i>
                Tambah User
        </a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($users as $u): ?>
            <tr>
                <td><?= $u['id']; ?></td>
                <td><?= $u['nama']; ?></td>
                <td><?= $u['email']; ?></td>
                <td><?= $u['no_hp']; ?></td>
                <td>
                    <?php if($u['role']=="admin"): ?>
                        <span class="role-admin">
                            Admin
                        </span>
                    <?php else: ?>
                        <span class="role-user">
                            User
                        </span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="#" class="btn-edit">
                        <i class="fa-solid fa-pen"></i>
                        Edit
                    </a>
                    <a href="#" class="btn-delete">
                        <i class="fa-solid fa-trash"></i>
                        Hapus
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
