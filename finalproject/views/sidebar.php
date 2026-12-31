<?php $isAdmin = ($_SESSION['staff']['role'] ?? '') === 'Admin'; ?>

<div id="mySidebar" class="col-auto bg-dark text-white offcanvas-lg offcanvas-start">
    <div class="p-4">
      
    <a href="<?= BASE_URL ?>" class="navbar-brand d-flex align-items-center">
        
    <img src="<?= BASE_URL ?>petcarry-logo-cartoon.png"
         alt="PetCarry Logo"
         width="45"
         height="45"
         class="me-2">

    <h5 class="mb-0 text-white">PetCarry</h5>
</a>

        <hr>

        <ul class="mynav nav nav-pills flex-column">
            <li class="nav-item mb-3 mt-2">
                <a href="<?= BASE_URL ?>" class="text-decoration-none text-white">
                    <i class="bi bi-house-fill me-2"></i>
                    Home
                </a>
            </li>

            <?php if ($isAdmin): ?>
            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>dashboardcontroller" class="text-decoration-none text-white">
                    <i class="bi bi-bar-chart-line-fill me-2"></i>
                    Dashboard
                </a>
            </li>
            <?php endif; ?>

            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>productcontroller" class="text-decoration-none text-white">
                    <i class="bi bi-box-seam me-2"></i>
                    Products
                </a>
            </li>

            <?php if ($isAdmin): ?>
            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>customercontroller" class="text-decoration-none text-white">
                    <i class="bi bi-people-fill me-2"></i>
                    Customers
                </a>
            </li>
            <?php endif; ?>

            <?php if ($isAdmin): ?>
            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>staffcontroller" class="text-decoration-none text-white">
                    <i class="bi bi-person-badge-fill me-2"></i>
                    Staffs
                </a>
            </li>
            <?php endif; ?>

            <li class="nav-item mb-3">
                <a href="<?= BASE_URL ?>ordercontroller" class="text-decoration-none text-white">
                    <i class="bi bi-cart-fill me-2"></i>
                    Orders
                </a>
            </li>
        </ul>

        <hr>

        <?php if (!empty($_SESSION['staff'])): ?>
        <div class="dropdown">
            <a href="#" class="text-decoration-none text-white dropdown-toggle d-inline-block align-middle" data-bs-toggle="dropdown">

                <div class="rounded-circle bg-secondary text-center d-inline-block align-middle"
                    style="width: 50px; height: 50px; line-height: 50px;">
                    <i class="bi bi-person-fill text-white fs-4"></i>
                </div>

                <div class="d-inline-block align-middle ms-2 text-start">
                    <h6 class="mb-0 text-nowrap"><?= htmlspecialchars($_SESSION['staff']['name']) ?></h6>
                    <small class="text-white-50 text-nowrap d-block"><?= htmlspecialchars($_SESSION['staff']['email']) ?></small>
                    <span class="badge bg-primary mt-1"><?= htmlspecialchars($_SESSION['staff']['role']) ?></span>
                </div>

            </a>

            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <form action="<?= BASE_URL ?>authcontroller/logout" method="post">
                        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['logout_token'] ?? '') ?>">
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
        <?php else: ?>
            <a href="<?= BASE_URL ?>authcontroller" class="text-decoration-none text-white">
                <i class="bi bi-box-arrow-in-right me-2"></i> Login
            </a>
        <?php endif; ?>

    </div>
</div>
