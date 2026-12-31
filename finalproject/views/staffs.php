<?php
ob_start();
?>


<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Staffs</h2>
        <p class="text-muted mb-0">Manage and track all your staffs</p>
    </div>
</div>


<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-person-badge text-primary me-2"></i>
                    <?= isset($astaff) ? 'Edit Staff' : 'Staff Form' ?>
                </h5>
                <small class="text-muted">Fill in the details of a staff member</small>
            </div>

            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>staffcontroller/<?= isset($astaff) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
            <div class="row g-3">

                <div class="col-md-6">
                    <label for="staff_num" class="form-label">
                        Staff ID <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="staff_num" id="staff_num"
                        class="form-control"
                        placeholder="Enter Staff ID"
                        value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_num']) : '' ?>" required>

                    <div class="invalid-feedback">
                        Please enter the staff ID.
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="staff_name" class="form-label">
                        Name <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="staff_name" id="staff_name"
                        class="form-control"
                        placeholder="Enter Staff Name"
                        value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_name']) : '' ?>" required>

                    <div class="invalid-feedback">
                        Please enter the staff name.
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="staff_phone" class="form-label">
                        Phone Number <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="staff_phone" id="staff_phone"
                        class="form-control"
                        placeholder="Enter Phone Number"
                        value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_phone']) : '' ?>" required>

                    <div class="invalid-feedback">
                        Please enter the phone number.
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="staff_email" class="form-label">
                        Email Address <span class="text-danger">*</span>
                    </label>
                    <input type="email" name="staff_email" id="staff_email"
                        class="form-control"
                        placeholder="Enter Email Address"
                        value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_email']) : '' ?>" required>

                    <div class="invalid-feedback">
                        Please enter a valid email address.
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="staff_password" class="form-label">
                        Password <?php if (!isset($astaff)): ?><span class="text-danger">*</span><?php endif; ?>
                    </label>
                    <input type="password" name="staff_password" id="staff_password"
                        class="form-control" placeholder="Enter password"
                        autocomplete="new-password" <?= isset($astaff) ? '' : 'required' ?>>
                    <div class="invalid-feedback">
                        Please enter the staff password.
                    </div>
                    <?php if (isset($astaff)): ?>
                        <div class="form-text">Leave blank to keep the current password.</div>
                    <?php endif; ?>
                </div>

                <div class="col-md-6">
                    <label for="staff_role" class="form-label">
                        Role <span class="text-danger">*</span>
                    </label>
                    <?php $selectedRole = $astaff['fld_staff_role'] ?? 'Normal Staff'; ?>
                    <select name="staff_role" id="staff_role" class="form-select" required>
                        <option value="">Select Role</option>
                        <option value="Admin" <?= $selectedRole === 'Admin' ? 'selected' : '' ?>>Admin</option>
                        <option value="Normal Staff" <?= $selectedRole === 'Normal Staff' ? 'selected' : '' ?>>Normal Staff</option>
                    </select>
                    <div class="invalid-feedback">
                        Please select a role.
                    </div>
                </div>

            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit" name="<?= isset($astaff) ? 'update' : 'create' ?>" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= isset($astaff) ? 'Update' : 'Create' ?>
                </button>

                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
            </div>

            <?php if (isset($astaff)): ?>
                <input type="hidden" name="original_staff_num" value="<?= htmlspecialchars($astaff['fld_staff_num']) ?>">
            <?php endif; ?>
        </form>

    </div>
</div>

<!-- Staffs List -->
<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-people text-primary me-2"></i>
                    Staffs List
                </h5>
                <small class="text-muted">List of registered staff members</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($staffs ?? []) ?> items</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table id="staffsTable" class="table table-striped table-hover align-middle js-data-table">
                <thead class="table-dark">
                    <tr>
                        <th>Staff ID</th>
                        <th>Name</th>
                        <th>Phone Number</th>
                        <th>Email Address</th>
                        <th>Role</th>
                        <th class="no-export">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($staffs)): ?>
                        <?php foreach ($staffs as $staff): ?>
                            <tr>
                                <td><?= htmlspecialchars($staff['fld_staff_num']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_name']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_phone']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_email']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_role'] ?? 'Normal Staff') ?></td>
                                <td>
                                    <?php if (trim($staff['fld_staff_num'] ?? '') !== ''): ?>
                                    <a href="<?= BASE_URL ?>staffcontroller/edit/<?= rawurlencode($staff['fld_staff_num']) ?>" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="<?= BASE_URL ?>staffcontroller/delete/<?= rawurlencode($staff['fld_staff_num']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete?');">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                    <?php else: ?>
                                        <span class="text-danger">Missing Staff ID</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?php if (!empty($flash)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="staffsToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-info-circle-fill me-2"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('staffsToast');
    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000
        });
        toast.show();
    }
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/layout.php';
?>