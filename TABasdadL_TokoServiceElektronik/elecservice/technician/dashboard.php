<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
require_teknisi();

if ($_POST && isset($_POST['update_status'])) {
    $id = $_POST['id'];
    $status = $_POST['status'];
    pg_query_params($conn, "UPDATE services SET status = $1 WHERE id = $2 AND technician_id = $3", [
        $status,
        $id,
        $_SESSION['user_id']
    ]);
    header("Location: dashboard.php");
    exit();
}

$services = pg_query_params($conn, "
    SELECT s.*, dt.name AS device_name
    FROM services s
    JOIN device_types dt ON s.device_type_id = dt.id
    WHERE s.technician_id = $1
    ORDER BY s.created_at DESC
", [$_SESSION['user_id']]);
?>

<?php include '../includes/header.php'; ?>
<h2>🛠️ Dashboard Teknisi</h2>
<p>Update status perbaikan Anda di sini.</p>

<table class="table">
    <thead>
        <tr>
            <th>Pelanggan</th>
            <th>Perangkat</th>
            <th>Keluhan</th>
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
                <td>
                    <span
                        class="badge bg-<?= $s['status'] == 'selesai' ? 'success' : ($s['status'] == 'proser' ? 'warning' : 'info') ?>">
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