<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
require_admin();

// Ekspor CSV
if (isset($_GET['export'])) {
    if ($_GET['export'] == 'completed') {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="service_selesai.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Pelanggan', 'Perangkat', 'Biaya', 'Selesai']);
        $res = pg_query($conn, "SELECT * FROM view_completed_services");
        while ($row = pg_fetch_assoc($res)) {
            fputcsv($output, $row);
        }
        fclose($output);
        exit();
    }
}

// Refresh materialized view (via stored procedure)
if (isset($_POST['refresh_issues'])) {
    pg_query($conn, "CALL refresh_top_issues()");
    $refresh_msg = "Analisis kerusakan diperbarui!";
}
?>

<?php include '../includes/header.php'; ?>
<h2>📊 Laporan Service</h2>

<?php if (isset($refresh_msg)): ?>
    <div class="alert alert-success"><?= $refresh_msg ?></div>
<?php endif; ?>

<!-- Tombol Refresh & Ekspor -->
<div class="mb-3">
    <form method="POST" class="d-inline">
        <button type="submit" name="refresh_issues" class="btn btn-warning">🔄 Update Analisis Kerusakan</button>
    </form>
    <a href="?export=completed" class="btn btn-success ms-2">📤 Ekspor Service Selesai (CSV)</a>
</div>

<!-- Laporan 1: Service Selesai -->
<h4>✅ Service Selesai (Bulan Ini)</h4>
<table class="table table-sm">
    <thead>
        <tr>
            <th>ID</th>
            <th>Pelanggan</th>
            <th>Perangkat</th>
            <th>Biaya</th>
            <th>Selesai</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $res = pg_query($conn, "SELECT * FROM view_completed_services WHERE created_at >= date_trunc('month', now())");
        while ($row = pg_fetch_assoc($res)):
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['customer_name']) ?></td>
                <td><?= htmlspecialchars($row['device_name']) ?></td>
                <td>Rp <?= number_format($row['estimated_cost'], 0, ',', '.') ?></td>
                <td><?= $row['completed_at'] ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<!-- Laporan 2: Top Kerusakan -->
<h4>🔥 Jenis Kerusakan Paling Banyak</h4>
<table class="table table-sm">
    <thead>
        <tr>
            <th>Kata Kunci</th>
            <th>Frekuensi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $res = pg_query($conn, "SELECT * FROM materialized_view_top_issues");
        while ($row = pg_fetch_assoc($res)):
            ?>
            <tr>
                <td><?= htmlspecialchars($row['word']) ?></td>
                <td><?= $row['freq'] ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include '../includes/footer.php'; ?>