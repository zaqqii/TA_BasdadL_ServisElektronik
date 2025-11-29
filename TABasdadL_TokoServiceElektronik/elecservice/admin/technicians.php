<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
require_admin();

// Tambah
if ($_POST && isset($_POST['add'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $spec = $_POST['specialization'];
    pg_query_params($conn, "INSERT INTO technicians (name, phone, specialization) VALUES ($1, $2, $3)", [$name, $phone, $spec]);
    header("Location: technicians.php");
    exit();
}

// Hapus
if (isset($_GET['delete'])) {
    pg_query_params($conn, "DELETE FROM technicians WHERE id = $1", [$_GET['delete']]);
    header("Location: technicians.php");
    exit();
}

$technicians = pg_query($conn, "SELECT * FROM technicians ORDER BY name");
?>

<?php include '../includes/header.php'; ?>
<h2>👨‍🔧 Manajemen Teknisi</h2>

<!-- Form Tambah -->
<form method="POST" class="card p-3 mb-4">
    <h5>Tambah Teknisi</h5>
    <div class="row">
        <div class="col-md-4"><input type="text" name="name" class="form-control" placeholder="Nama" required></div>
        <div class="col-md-3"><input type="text" name="phone" class="form-control" placeholder="No HP"></div>
        <div class="col-md-3"><input type="text" name="specialization" class="form-control" placeholder="Spesialisasi">
        </div>
        <div class="col-md-2"><button type="submit" name="add" class="btn btn-success">Tambah</button></div>
    </div>
</form>

<!-- Daftar -->
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>HP</th>
            <th>Spesialisasi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($t = pg_fetch_assoc($technicians)): ?>
            <tr>
                <td><?= htmlspecialchars($t['name']) ?></td>
                <td><?= htmlspecialchars($t['phone']) ?></td>
                <td><?= htmlspecialchars($t['specialization']) ?></td>
                <td>
                    <a href="?delete=<?= $t['id'] ?>" class="btn btn-sm btn-danger"
                        onclick="return confirm('Hapus?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>