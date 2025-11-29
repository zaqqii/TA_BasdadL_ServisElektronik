<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
require_admin();
?>

<?php include '../includes/header.php'; ?>

<h2>📊 Dashboard Admin</h2>

<div class="row">
    <?php
    $total = pg_fetch_result(pg_query($conn, "SELECT COUNT(*) FROM services"), 0, 0);
    $pending = pg_fetch_result(pg_query($conn, "SELECT COUNT(*) FROM services WHERE status != 'selesai'"), 0, 0);
    $revenue = pg_fetch_result(pg_query($conn, "SELECT COALESCE(SUM(estimated_cost), 0) FROM services WHERE status = 'selesai'"), 0, 0);
    ?>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <h5>Total Service</h5>
                <h3><?= $total ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-dark">
            <div class="card-body">
                <h5>Pending</h5>
                <h3><?= $pending ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <h5>Pendapatan</h5>
                <h3>Rp <?= number_format($revenue, 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>