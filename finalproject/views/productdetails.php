<?php
$product = isset($product) && is_array($product) ? $product : [];
$image = basename(trim($product['fld_product_image'] ?? ''));
ob_start();
?>
<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Product Details</h2>
        <p class="text-muted mb-0"><?= htmlspecialchars($product['fld_product_num']) ?> — <?= htmlspecialchars($product['fld_product_name']) ?></p>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-5 text-center">
                <?php if ($image !== '' && $image !== '.' && $image !== '..'): ?>
                    <img src="<?= BASE_URL ?>images/<?= rawurlencode($image) ?>" alt="<?= htmlspecialchars($product['fld_product_name']) ?>" class="img-fluid rounded">
                <?php else: ?>
                    <p class="text-muted">No image available for this product.</p>
                <?php endif; ?>
            </div>
            <div class="col-md-7">
                <h3><?= htmlspecialchars($product['fld_product_name']) ?></h3>
                <h4 class="text-primary mb-3">RM<?= number_format((float)$product['fld_product_price'], 2) ?></h4>
                <dl class="row">
                    <?php
                    $labels = [
                        'fld_product_num' => 'Product ID',
                        'fld_product_type' => 'Type',
                        'fld_product_size' => 'Size',
                        'fld_product_colour' => 'Colour',
                        'fld_product_material' => 'Material',
                        'fld_product_weight_capacity' => 'Weight capacity (kg)',
                        'fld_product_quantity' => 'Quantity'
                    ];
                    foreach ($labels as $field => $label):
                    ?>
                        <dt class="col-sm-5"><?= htmlspecialchars($label) ?></dt>
                        <dd class="col-sm-7"><?= htmlspecialchars((string)($product[$field] ?? '')) ?></dd>
                    <?php endforeach; ?>
                </dl>
                <a href="<?= BASE_URL ?>productcontroller" class="btn btn-secondary">Back to Products</a>
                <?php if (($_SESSION['staff']['role'] ?? '') === 'Admin'): ?>
                    <a href="<?= BASE_URL ?>productcontroller/edit/<?= rawurlencode($product['fld_product_num']) ?>" class="btn btn-warning">Edit Product</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>
