<?php
ob_start();

$maxMonthly = 1;
foreach (($monthlySales ?? []) as $row) {
    $maxMonthly = max($maxMonthly, (int)$row['units_sold']);
}
$maxProduct = 1;
foreach (($bestSellers ?? []) as $row) {
    $maxProduct = max($maxProduct, (int)$row['units_sold']);
}
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Dashboard</h2>
        <p class="text-muted mb-0">Historical order analysis powered by Google Gemini</p>
    </div>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-warning">
        <strong>Gemini analysis unavailable:</strong>
        <?= htmlspecialchars($error) ?>
        <div class="mt-1">The tables below still show real database statistics.</div>
    </div>
<?php endif; ?>

<div class="row g-4">

    <div class="col-xl-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5><i class="bi bi-graph-up text-primary me-2"></i>Monthly Sales Trend</h5>
                <p class="text-muted">Sales volume (units sold) by order month.</p>

                <?php if (empty($monthlySales)): ?>
                    <p class="text-muted">No historical orders found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead><tr><th>Month</th><th>Orders</th><th>Units sold</th></tr></thead>
                            <tbody>
                                <?php foreach ($monthlySales as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars((string)$row['month']) ?></td>
                                        <td><?= (int)$row['orders_count'] ?></td>
                                        <td>
                                            <strong><?= (int)$row['units_sold'] ?></strong>
                                            <div class="progress" role="progressbar" aria-label="Units sold"
                                                aria-valuenow="<?= (int)$row['units_sold'] ?>" aria-valuemin="0"
                                                aria-valuemax="<?= $maxMonthly ?>">
                                                <div class="progress-bar" style="width: <?= max(0, min(100, (int)$row['units_sold'] / $maxMonthly * 100)) ?>%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <hr>
                <h6><i class="bi bi-stars text-primary me-1"></i>Gemini Analysis</h6>
                <p class="mb-0"><?= htmlspecialchars($analysis['sales_analysis'] ?? 'Awaiting Gemini analysis.') ?></p>
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h5><i class="bi bi-box-seam text-primary me-2"></i>Best-Selling Products</h5>
                <p class="text-muted">Products ranked by total units ordered.</p>

                <?php if (empty($bestSellers)): ?>
                    <p class="text-muted">No order details found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead><tr><th>Product</th><th>Units sold</th></tr></thead>
                            <tbody>
                                <?php foreach ($bestSellers as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['product_id'] . ' — ' . $row['product_name']) ?></td>
                                        <td>
                                            <strong><?= (int)$row['units_sold'] ?></strong>
                                            <div class="progress" role="progressbar" aria-label="Units sold"
                                                aria-valuenow="<?= (int)$row['units_sold'] ?>" aria-valuemin="0"
                                                aria-valuemax="<?= $maxProduct ?>">
                                                <div class="progress-bar bg-success" style="width: <?= max(0, min(100, (int)$row['units_sold'] / $maxProduct * 100)) ?>%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

                <hr>
                <h6><i class="bi bi-stars text-primary me-1"></i>Gemini Analysis</h6>
                <p class="mb-0"><?= htmlspecialchars($analysis['product_analysis'] ?? 'Awaiting Gemini analysis.') ?></p>
            </div>
        </div>
    </div>
</div>

<p class="text-muted small mt-3">
    Figures reflect the current order records; sales volume is measured in units rather than revenue.
</p>
<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>
