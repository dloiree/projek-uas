
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

    <div class="sidebar-brand">
        <a class="brand-link">
            <img
                src="assets/img/pp.png"
                alt="Warung Amar"
                class="brand-image opacity-75 shadow"
            />
            <span class="brand-text fw-light">Warung Amar</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="sidebar-nav-custom">

            <ul class="nav sidebar-menu flex-column" id="navigation">

                <li class="nav-item">
                    <a href="dashboard.php"
                       class="nav-link <?= $currentPage == 'dashboard.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-house"></i>
                        <p>Home</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="menu.php"
                       class="nav-link <?= $currentPage == 'menu.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-fork-knife"></i>
                        <p>Menu</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="cart.php"
                       class="nav-link <?= $currentPage == 'cart.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-cart"></i>
                        <p>Cart</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="history.php"
                       class="nav-link <?= $currentPage == 'history.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-clock"></i>
                        <p>History</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="profile.php"
                      class="nav-link <?= $currentPage == 'profile.php' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-person-circle"></i>
                        <p>Profile</p>
                    </a>
                </li>

                <li class="nav-item sidebar-logout">
                    <a href="index.php" class="nav-link">
                        <i class="nav-icon bi bi-door-open"></i>
                        <p>Log Out</p>
                    </a>
                </li>

            </ul>

        </nav>
    </div>

</aside>
