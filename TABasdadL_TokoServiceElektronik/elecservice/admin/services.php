<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
require_admin();

// Ambil data master
$device_types = pg_query($conn, "SELECT * FROM device_types");
$technicians = pg_query($conn, "SELECT * FROM technicians WHERE active = true");

// Tambah service
if ($_POST && isset($_POST['add_service'])) {
    pg_query("BEGIN");
    try {
        $sql = "INSERT INTO services (customer_name, phone, device_type_id, complaint, estimated_cost, technician_id) 
                VALUES ($1, $2, $3, $4, $5, $6)";
        pg_query_params($conn, $sql, [
            $_POST['customer_name'],
            $_POST['phone'],
            $_POST['device_type_id'],
            $_POST['complaint'],
            $_POST['estimated_cost'],
            $_POST['technician_id'] ?: null
        ]);
        pg_query("COMMIT");
        header("Location: services.php");
        exit();
    } catch (Exception $e) {
        pg_query("ROLLBACK");
        $error = "Gagal menyimpan service.";
    }
}

// Update status
if ($_POST && isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    pg_query_params($conn, "UPDATE services SET status = $1 WHERE id = $2", [$status, $id]);
    header("Location: services.php");
    exit();
}

$services = pg_query($conn, "
    SELECT s.*, dt.name AS device_name, t.name AS technician_name
    FROM services s
    LEFT JOIN device_types dt ON s.device_type_id = dt.id
    LEFT JOIN technicians t ON s.technician_id = t.id
    ORDER BY s.created_at DESC
");
?>

<?php include '../includes/header.php'; ?>
<h2>📥 Penerimaan & Tracking Service</h2>

<!-- Form Terima -->
<form method="POST" class="card p-3 mb-4">
    <h5>Terima Service Baru</h5>
    <div class="row">
        <div class="col-md-3"><input type="text" name="customer_name" class="form-control" placeholder="Nama Pelanggan"
                required></div>
        <div class="col-md-2"><input type="text" name="phone" class="form-control" placeholder="No HP"></div>
        <div class="col-md-2">
            <select name="device_type_id" class="form-control" required>
                <option value="">-- Jenis Perangkat --</option>
                <?php while ($dt = pg_fetch_assoc($device_types)): ?>
                    <option value="<?= $dt['id'] ?>"><?= htmlspecialchars($dt['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-3"><input type="text" name="complaint" class="form-control" placeholder="Keluhan" required>
        </div>
        <div class="col-md-1"><input type="number" name="estimated_cost" class="form-control" placeholder="Biaya"
                required></div>
        <div class="col-md-1">
            <select name="technician_id" class="form-control">
                <option value="">-- Assign --</option>
                <?php pg_result_seek($technicians, 0);
                while ($t = pg_fetch_assoc($technicians)): ?>
                    <option value="<?= $t['id'] ?>"><?= htmlspecialchars($t['name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="col-md-1"><button type="submit" name="add_service" class="btn btn-primary">Simpan</button></div>
    </div>
</form>

<!-- Daftar Service -->
<table class="table table-striped">
    <thead>
        <tr>
            <th>Pelanggan</th>
            <th>Perangkat</th>
            <th>Keluhan</th>
            <th>Biaya</th>
            <th>Teknisi</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($s = pg_fetch_assoc($services)): ?>
            <tr>
                <td><?= htmlspecialchars($s['customer_name']) ?></td>
                <td><?= htmlspecialchars($s['device_name']) ?></td>
                <td><?= htmlspecialchars($s['complaint']) ?></td>
                <td>Rp <?= number_format($s['estimated_cost'], 0, ',', '.') ?></td>
                <td><?= htmlspecialchars($s['technician_name'] ?? '–') ?></td>
                <td>
                    <span
                        class="badge bg-<?= $s['status'] == 'selesai' ? 'success' : ($s['status'] == 'proses' ? 'warning' : 'info') ?>">
                        <?= $s['status'] ?>
                    </span>
                </td>
                <td>
                    <form method="POST" style="display:inline">
                        <input type="hidden" name="id" value="<?= $s['id'] ?>">
                        <select name="status" onchange="this.form.submit()">
                            <option <?= $s['status'] == 'diagnosa' ? 'selected' : '' ?>>diagnosa</option>
                            <option <?= $s['status'] == 'proses' ? 'selected' : '' ?>>proses</option>
                            <option <?= $s['status'] == 'selesai' ? 'selected' : '' ?>>selesai</option>
                        </select>
                        <input type="hidden" name="update_status" value="1">
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>