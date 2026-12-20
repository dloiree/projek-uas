<?php
require_once 'order_helper.php';

$orders = array_reverse($_SESSION['restaurant_orders']);

$totalOrders = count($orders);

$processingOrders = 0;
$completedOrders = 0;

foreach ($orders as $order) {
    $status = strtolower($order['status'] ?? 'processing');

    if ($status === 'processing') {
        $processingOrders++;
    } elseif ($status === 'completed') {
        $completedOrders++;
    }
}

?>

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Order History | Restaurant</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="adminlte.css">
    <link rel="stylesheet" href="sidebar.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <style>
    .app-main {
    width: 100%;
    min-width: 0;
    min-height: 100vh;
    }

    .food-page {
        width: 100%;
        max-width: 1240px;
        min-width: 0;
        margin: 0 auto;
        padding: 26px 22px 48px;
        box-sizing: border-box;
        color: #25231f;
    }

    .food-page *,
    .food-page *::before,
    .food-page *::after {
        box-sizing: border-box;
    }

    @media (max-width: 576px) {
        .food-page {
            width: 100%;
            padding: 20px 14px 35px;
        }
    }

    .food-topline {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
    }

    .food-eyebrow {
        color: #b85c38;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .food-heading {
        font-size: 32px;
        font-weight: 750;
        margin: 5px 0;
    }

    .food-subtitle {
        color: #858078;
        font-size: 13px;
    }

    .food-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 17px;
        border-radius: 9px;
        background: #b85c38;
        color: white !important;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    .food-panel {
        background: white;
        border: 1px solid #eee8e2;
        border-radius: 15px;
        padding: 20px;
    }

    .food-table {
        width: 100%;
        border-collapse: collapse;
    }

    .food-table th {
        font-size: 11px;
        color: #858078;
        padding: 12px;
        border-bottom: 1px solid #eee8e2;
        text-align: left;
    }

    .food-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #f2eeea;
        font-size: 13px;
        vertical-align: middle;
    }

    .food-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
        background: #eaf6ed;
        color: #37824a;
    }

    .food-empty {
        text-align: center;
        padding: 55px 20px;
    }

    .food-status.completed {
    background: #eaf6ed;
    color: #37824a;
    }

    .food-status.processing {
        background: #fff4df;
        color: #a76a13;
    }

    /* SAMAKAN WARNA HEADER DAN FOOTER DENGAN HOME */
    .app-header {
        background-color: #212529 !important;
        color: #6c757d !important;
        border-bottom: 1px solid #343a40 !important;
    }

    .app-header .nav-link,
    .app-header .navbar-nav .nav-link {
        color: #ced4da !important;
    }

    .app-footer {
        background-color: #212529 !important;
        color: #ced4da !important;
        border-top: 1px solid #343a40 !important;
    }

    .app-footer a {
        color: #0d6efd !important;
    }
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

<?php include('header.php'); ?>
<?php include('sidebar.php'); ?>

<main class="app-main">

<div class="food-page">

    <div class="food-topline">

        <div>
            <div class="food-eyebrow">Your activity</div>
            <h1 class="food-heading">Order History</h1>

            <p class="food-subtitle">
                Lihat daftar pesanan yang pernah kamu buat.
            </p>
        </div>

        <a href="menu.php" class="food-btn">
            <i class="bi bi-plus-lg"></i>
            Order Again
        </a>

    </div>

    <?php if (isset($_GET['checkout']) && $_GET['checkout'] === 'success'): ?>

        <div class="alert alert-success">
            <i class="bi bi-check-circle me-1"></i>
            Checkout berhasil. Pesananmu sudah tercatat.
        </div>

    <?php endif; ?>

   
    <div class="row g-3 mb-4">

        <!-- TOTAL ORDERS -->
        <div class="col-md-3">
            <div class="food-panel">
                <span class="food-subtitle">Total Orders</span>

                <div class="fs-3 fw-bold mt-2">
                    <?= $totalOrders; ?>
                </div>

                <small class="food-subtitle">
                    All-time orders
                </small>
            </div>
        </div>

        <!-- PROCESSING -->
        <div class="col-md-3">
            <div class="food-panel">
                <span class="food-subtitle">Processing</span>

                <div class="fs-3 fw-bold mt-2">
                    <?= $processingOrders; ?>
                </div>

                <small class="food-subtitle">
                    Waiting to be processed
                </small>
            </div>
        </div>

        <!-- COMPLETED -->
        <div class="col-md-3">
            <div class="food-panel">
                <span class="food-subtitle">Completed</span>

                <div class="fs-3 fw-bold mt-2">
                    <?= $completedOrders; ?>
                </div>

                <small class="food-subtitle">
                    Successfully completed orders
                </small>
            </div>
        </div>

        <!-- CART ITEMS -->
        <div class="col-md-3">
            <div class="food-panel">
                <span class="food-subtitle">Cart Items</span>

                <div class="fs-3 fw-bold mt-2">
                    <?= cart_count(); ?>
                </div>

                <small class="food-subtitle">
                    Items not checked out
                </small>
            </div>
        </div>

    </div>


    <div class="food-panel">

        <h3 class="fs-5 fw-bold">
            Recent Orders
        </h3>

        <p class="food-subtitle">
            Riwayat transaksi terbaru
        </p>

        <?php if (!$orders): ?>

            <div class="food-empty">

                <i class="bi bi-receipt fs-1"></i>

                <h3>Belum ada pesanan</h3>

                <p>
                    Pesanan yang sudah kamu checkout akan muncul di sini.
                </p>

                <a href="menu.php" class="food-btn">
                    Pilih Menu
                </a>

            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table class="food-table">

                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach ($orders as $order): ?>

                        <tr>

                            <td class="fw-bold">
                                #<?= e($order['order_id']); ?>
                            </td>

                            <td>
                                <?= date('d M Y, H:i', strtotime($order['date'])); ?>
                            </td>

                            <td>
                                <?= array_sum(array_column($order['items'], 'qty')); ?>
                                items
                            </td>

                            <td class="fw-bold">
                                <?= rupiah($order['total']); ?>
                            </td>

                            <td>
                                <?php
                                    $status = $order['status'] ?? 'Processing';
                                    $statusClass = strtolower($status);
                                ?>

                                <span class="food-status <?= e($statusClass); ?>">
                                    <?= e($status); ?>
                                </span>
                            </td>

                            <td>

                                <details>

                                    <summary class="btn btn-sm btn-light">
                                        View
                                    </summary>

                                    <div class="mt-2">

                                        <?php foreach ($order['items'] as $item): ?>

                                            <div>
                                                <?= e($item['name']); ?>
                                                × <?= (int)$item['qty']; ?>

                                                — <?= rupiah($item['price'] * $item['qty']); ?>
                                            </div>

                                        <?php endforeach; ?>

                                    </div>

                                </details>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

    <div class="alert alert-light mt-3">
        <i class="bi bi-info-circle me-1"></i>
        Riwayat pesanan saat ini disimpan menggunakan PHP Session,
        belum tersimpan permanen ke database.
    </div>

</div>

</main>

<?php include('footer.php'); ?>

</div>

<script
    src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    crossorigin="anonymous"
></script>

<!-- Bootstrap 5 -->
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"
    crossorigin="anonymous"
></script>

<!-- AdminLTE -->
<script src="./js/adminlte.js"></script>

</body>
</html>
