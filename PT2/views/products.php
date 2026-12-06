
<?php

$types     = ['Bubble Carrier', 'Mesh Carrier', 'Expandable Carrier', 'Front Carrier'];
$sizes     = ['Small', 'Medium', 'Large'];
$colours   = ['Black', 'Pink', 'Grey', 'Red', 'Blue'];
$materials = ['Oxford Fabric', 'Polyester', 'PC', 'Canvas'];

$selType     = $aproduct['fld_product_type'] ?? '';
$selSize     = $aproduct['fld_product_size'] ?? '';
$selColour   = $aproduct['fld_product_colour'] ?? '';
$selMaterial = $aproduct['fld_product_material'] ?? '';

ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">Manage and track all your pet carrier products</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?php echo isset($aproduct) ? 'Edit Product' : 'Product Form'; ?>
                </h5>
                <small class="text-muted">Fill in the details of a product</small>
            </div>

            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>

            <div class="row g-3">

                <div class="col-md-3">
                    <label for="pid" class="form-label">Product ID <span class="text-danger">*</span></label>
                    <input name="product_num" id="pid" type="text" class="form-control" placeholder="Enter Product ID"
                        value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_num']) : ''; ?>" required>
                </div>

                <div class="col-md-3">
                    <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                    <input name="product_name" id="name" type="text" class="form-control" placeholder="Enter Product Name"
                        value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_name']) : ''; ?>" required>
                </div>

                <div class="col-md-3">
                    <label for="type" class="form-label">Type <span class="text-danger">*</span></label>
                    <select name="product_type" id="type" class="form-select" required>
                        <option value="">Select Type</option>
                        <?php foreach ($types as $type): ?>
                            <option value="<?= htmlspecialchars($type) ?>" <?= $selType === $type ? 'selected' : '' ?>>
                                <?= htmlspecialchars($type) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="size" class="form-label">Size <span class="text-danger">*</span></label>
                    <select name="product_size" id="size" class="form-select" required>
                        <option value="">Select Size</option>
                        <?php foreach ($sizes as $size): ?>
                            <option value="<?= htmlspecialchars($size) ?>" <?= $selSize === $size ? 'selected' : '' ?>>
                                <?= htmlspecialchars($size) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="colour" class="form-label">Colour <span class="text-danger">*</span></label>
                    <select name="product_colour" id="colour" class="form-select" required>
                        <option value="">Select Colour</option>
                        <?php foreach ($colours as $colour): ?>
                            <option value="<?= htmlspecialchars($colour) ?>" <?= $selColour === $colour ? 'selected' : '' ?>>
                                <?= htmlspecialchars($colour) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="material" class="form-label">Material <span class="text-danger">*</span></label>
                    <select name="product_material" id="material" class="form-select" required>
                        <option value="">Select Material</option>
                        <?php foreach ($materials as $material): ?>
                            <option value="<?= htmlspecialchars($material) ?>" <?= $selMaterial === $material ? 'selected' : '' ?>>
                                <?= htmlspecialchars($material) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="weight_capacity" class="form-label">Weight Capacity (kg) <span class="text-danger">*</span></label>
                    <input name="product_weight_capacity" id="weight_capacity" type="number" class="form-control" placeholder="Enter Weight Capacity"
                        value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_weight_capacity']) : ''; ?>" required min="0.1" step="0.1">
                </div>

                <div class="col-md-3">
                    <label for="price" class="form-label">Price (RM) <span class="text-danger">*</span></label>
                    <input name="product_price" id="price" type="number" class="form-control" placeholder="Enter Price"
                        value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_price']) : ''; ?>" required min="0" step="0.01">
                </div>

                <div class="col-md-3">
                    <label for="quantity" class="form-label">Quantity <span class="text-danger">*</span></label>
                    <input name="product_quantity" id="quantity" type="number" class="form-control" placeholder="Enter Quantity"
                        value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_quantity']) : ''; ?>" required min="0">
                </div>

                <div class="col-md-3">
                    <label for="product_image" class="form-label">Image</label>
                    <input name="product_image" id="product_image" type="text" class="form-control" placeholder="Enter image filename"
                        value="<?php echo isset($aproduct) ? htmlspecialchars($aproduct['fld_product_image'] ?? '') : ''; ?>">
                </div>

            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit" name="<?= isset($aproduct) ? 'update' : 'create' ?>" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= isset($aproduct) ? 'Update' : 'Create' ?>
                </button>

                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
            </div>

            <?php if (isset($aproduct)): ?>
                <input type="hidden" name="original_product_num" value="<?php echo htmlspecialchars($aproduct['fld_product_num']); ?>">
            <?php endif; ?>

        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i>
                    Product List
                </h5>
                <small class="text-muted">View and manage all products in the inventory</small>
            </div>

            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($products ?? []) ?> items</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table class="table table-striped table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>Product ID</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Size</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($products)): ?>

                        <?php foreach ($products as $product): ?>

                            <?php
                            $imageName = trim($product['fld_product_image'] ?? '');
                            ?>

                            <tr>
                                <td><?php echo htmlspecialchars($product['fld_product_num']); ?></td>

                                <td><?php echo htmlspecialchars($product['fld_product_name']); ?></td>

                                <td><?php echo htmlspecialchars($product['fld_product_type']); ?></td>

                                <td><?php echo htmlspecialchars($product['fld_product_size']); ?></td>

                                <td>RM<?php echo number_format((float)$product['fld_product_price'], 2); ?></td>

                                <td>

                                    <a href="<?= BASE_URL ?>productcontroller/edit/<?php echo htmlspecialchars($product['fld_product_num']); ?>"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <?php if (!empty($imageName)): ?>

                                        <a href="<?= BASE_URL ?>images/<?= rawurlencode($imageName); ?>"
                                           target="_blank"
                                           class="btn btn-sm btn-info text-white">
                                            <i class="bi bi-image"></i>
                                        </a>

                                    <?php endif; ?>

                                    <a href="<?= BASE_URL ?>productcontroller/delete/<?= htmlspecialchars($product['fld_product_num']) ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure to delete?');">
                                        <i class="bi bi-trash"></i>
                                    </a>

                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center">No products found</td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>
</div>

<?php

$content = ob_get_clean();
require_once 'layout.php';

?>
